<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\MembersImport;
use App\Exports\MembersTemplateExport;

class MemberController extends Controller
{
    public function index()
    {
        // Menarik data member beserta riwayat transaksi paket terbarunya
        $members = Member::withCount('attendances')->with([
            "membershipTransactions" => function ($query) {
                $query->orderBy("active_until", "desc")->with("package");
            },
        ])
            ->orderBy("created_at", "desc")
            ->get();

        return view("admin.members.index", compact("members"));
    }

    // Fungsi Ekspor ke Excel (Format CSV)
    public function exportExcel()
    {
        $members = Member::withCount('attendances')->with([
            "membershipTransactions" => function ($query) {
                $query->orderBy("active_until", "desc")->with("package");
            },
        ])
            ->orderBy("created_at", "desc")
            ->get();

        $filename = "Data_Member_Hasya_Gym_" . date("Ymd") . ".csv";

        return response()->streamDownload(function () use ($members) {
            $handle = fopen("php://output", "w");

            // Header Kolom Excel
            fputcsv($handle, [
                "ID Member",
                "Nama Lengkap",
                "Akun Instagram",
                "Usia",
                "Status",
                "Paket Permulaan/Terakhir",
                "Masa Aktif",
                "Total Kunjungan",
            ]);

            foreach ($members as $member) {
                $latestTx = $member->membershipTransactions->first();
                $packageName =
                    $latestTx && $latestTx->package
                        ? $latestTx->package->name
                        : "Belum Ada Paket";
                $activeUntil = $latestTx
                    ? Carbon::parse($latestTx->active_until)->format("d-m-Y")
                    : "-";

                fputcsv($handle, [
                    $member->member_code,
                    $member->name,
                    $member->instagram,
                    $member->age,
                    $member->status,
                    $packageName,
                    $activeUntil,
                    $member->attendances_count . "x",
                ]);
            }

            fclose($handle);
        }, $filename, [
            "Content-Type" => "text/csv; charset=UTF-8",
        ]);
    }

    // Fungsi Ekspor ke PDF
    public function exportPdf()
    {
        $currentMonthName = Carbon::now()->translatedFormat('F Y');
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        $members = Member::withCount('attendances')->with([
            "membershipTransactions" => function ($query) {
                $query->orderBy("active_until", "desc")->with("package");
            },
        ])
            ->orderBy("created_at", "desc")
            ->get();

        // Hitung Tiket Harian Bulan Ini (Dari Transaksi)
        $totalHarian = \App\Models\Transaction::whereHas('package', function($q) {
            $q->where('category', 'harian');
        })->whereBetween('created_at', [$startOfMonth, $endOfMonth])->count();

        // Hitung Statistik Member Aktif Berdasarkan Kategori
        $memberStats = DB::table('members')
            ->join('membership_transactions', 'members.id', '=', 'membership_transactions.member_id')
            ->join('membership_packages', 'membership_transactions.package_id', '=', 'membership_packages.id')
            ->where('members.status', 'aktif')
            ->whereIn('membership_transactions.id', function($query) {
                $query->select(DB::raw('MAX(id)'))
                    ->from('membership_transactions')
                    ->groupBy('member_id');
            })
            ->select('membership_packages.category', DB::raw('count(*) as total'))
            ->groupBy('membership_packages.category')
            ->get()
            ->pluck('total', 'category');

        $totalUmum = $memberStats->get('umum', 0);
        $totalPelajarLansia = $memberStats->get('pelajar_lansia', 0);
        $totalAktif = $totalUmum + $totalPelajarLansia + $totalHarian;

        $pdf = Pdf::loadView("admin.members.pdf", compact(
            "members", 
            "totalUmum", 
            "totalPelajarLansia", 
            "totalHarian",
            "totalAktif",
            "currentMonthName"
        ));

        // Atur ukuran kertas (opsional, A4 Landscape agar tabel muat)
        $pdf->setPaper("A4", "landscape");

        return $pdf->download("Data_Member_Hasya_Gym.pdf");
    }

    public function store(Request $request)
    {
        // 1. Validasi input, instagram & usia wajib jika tipe bulanan
        $request->validate([
            "name" => "required|string|max:255",
            "member_type" => "required|in:harian,bulanan",
            "instagram" => "required_if:member_type,bulanan",
            "age" => "required_if:member_type,bulanan",
        ]);

        if ($request->member_type === "bulanan") {
            // Cek Kuota Slot Member
            $activeSlots = Member::whereIn("status", ["aktif", "grace_period"])
                ->where("member_code", "like", "MEM-%")
                ->count();
                
            if ($activeSlots >= 215) {
                return back()->with("error", "Gagal mendaftar. Kuota member bulanan penuh (Maksimal 215 slot).");
            }
        }

        if ($request->member_type === "harian") {
            // --- LOGIKA HARIAN (HRN-0001, dst) ---

            // Cari data member harian terakhir
            $lastHarian = Member::where("member_code", "like", "HRN-%")
                ->orderBy("id", "desc")
                ->first();

            if ($lastHarian) {
                // Ambil angka terakhirnya saja (misal dari HRN-0005, ambil 5)
                $lastNumber = (int) substr($lastHarian->member_code, 4);
                $newNumber = $lastNumber + 1;
            } else {
                // Jika belum ada data sama sekali, mulai dari 1
                $newNumber = 1;
            }

            // Format angka menjadi 4 digit (0001, 0010, dst)
            $memberCode = "HRN-" . str_pad($newNumber, 4, "0", STR_PAD_LEFT);

            while (Member::where("member_code", $memberCode)->exists()) {
                $newNumber++;
                $memberCode = "HRN-" . str_pad($newNumber, 4, "0", STR_PAD_LEFT);
            }

            // Data opsional untuk harian
            $instagram = $request->instagram ?? "-";
            $age = $request->age ?? 0;
        } else {
            // --- LOGIKA BULANAN (MEM-INSTAGRAM-SEQUENCE) ---

            // Bersihkan nama instagram (Hapus @ dan karakter non-alfanumerik, jadikan UPPERCASE)
            $igPart = strtoupper(preg_replace('/[^a-zA-Z0-9]/', '', $request->instagram));
            
            $lastMonthly = Member::where("member_code", "like", "MEM-%")
                ->orderBy("id", "desc")
                ->first();
                
            if ($lastMonthly) {
                $parts = explode('-', $lastMonthly->member_code);
                if (count($parts) >= 3) {
                    $newNumber = ((int) end($parts)) + 1;
                } else {
                    $newNumber = Member::where("member_code", "like", "MEM-%")->count() + 1;
                }
            } else {
                $newNumber = 1;
            }
            
            $sequenceCode = str_pad($newNumber, 4, "0", STR_PAD_LEFT);
            $memberCode = "MEM-" . $igPart . "-" . $sequenceCode;

            while (Member::where("member_code", $memberCode)->exists()) {
                $newNumber++;
                $sequenceCode = str_pad($newNumber, 4, "0", STR_PAD_LEFT);
                $memberCode = "MEM-" . $igPart . "-" . $sequenceCode;
            }

            $instagram = $request->instagram;
            $age = $request->age;
        }

        // 3. Simpan ke database
        $newMember = Member::create([
            "name" => $request->name,
            "instagram" => $instagram,
            "member_code" => $memberCode,
            "age" => $age,
            "status" => "aktif",
        ]);

        return redirect()
            ->route("admin.members.show", $newMember->id)
            ->with(
                "success",
                "Member baru berhasil ditambahkan dengan ID: " . $memberCode,
            );
    }

    public function update(Request $request, Member $member)
    {
        $rules = [
            "name" => "required|string|max:255",
            "age" => "required|integer|min:12|max:100",
            "status" => "required|in:aktif,tidak aktif",
        ];

        // Instagram wajib jika tipenya member bulanan (berkode MEM-xxxx)
        if (str_starts_with($member->member_code, 'MEM-')) {
            $rules['instagram'] = 'required|string|max:255';
        } else {
            $rules['instagram'] = 'nullable|string|max:255';
        }

        $request->validate($rules);

        $member->update([
            "name" => $request->name,
            "instagram" => $request->instagram,
            "age" => $request->age,
            "status" => $request->status,
        ]);

        return redirect()
            ->route("admin.members.index")
            ->with("success", "Data member berhasil diperbarui!");
    }

    public function destroy(Member $member)
    {
        $member->delete();
        return redirect()
            ->route("admin.members.index")
            ->with("success", "Member berhasil dihapus!");
    }

    public function show(Member $member)
    {
        // Tarik data relasi absensi dan transaksi
        $member->load([
            "attendances" => function ($query) {
                $query->orderBy("check_in_time", "desc");
            },
            "membershipTransactions" => function ($query) {
                $query->orderBy("created_at", "desc")->with("package");
            },
        ]);

        $totalKunjungan = $member->attendances->count();
        $totalPengeluaran = \App\Models\Transaction::where(
            "member_id",
            $member->id,
        )->sum("total_amount");

        return view(
            "admin.members.show",
            compact("member", "totalKunjungan", "totalPengeluaran"),
        );
    }

    // ==========================================
    // FITUR IMPOR DATA MEMBER
    // ==========================================

    // 1. Fungsi Unduh Template XLSX
    public function downloadTemplate()
    {
        return Excel::download(new MembersTemplateExport, 'Template_Import_Member.xlsx');
    }

    // 2. Fungsi Proses Impor Excel
    public function importExcel(Request $request)
    {
        $request->validate(
            [
                "file" => "required|mimes:xlsx,xls,csv,txt|max:2048",
            ],
            [
                "file.mimes" => "Format file harus Excel (.xlsx, .xls) atau CSV!",
                "file.max" => "Ukuran maksimal file adalah 2MB.",
            ],
        );

        $import = new MembersImport();
        Excel::import($import, $request->file("file"));

        return redirect()
            ->route("admin.members.index")
            ->with(
                "success",
                $import->count . " Data pelanggan berhasil diimpor dari dokumen Excel!",
            );
    }

    public function generateActivationCode(Member $member, Request $request)
    {
        $chars = '23456789ABCDEFGHJKLMNPQRSTUVWXYZ';
        $plainCode = '';
        for ($i = 0; $i < 8; $i++) {
            $plainCode .= $chars[random_int(0, strlen($chars) - 1)];
        }

        $member->forceFill([
            'activation_code' => \Illuminate\Support\Facades\Hash::make($plainCode),
            'activation_code_expires_at' => now()->addHours(24),
        ])->save();

        \App\Models\ActivityLog::create([
            'user_id' => \Illuminate\Support\Facades\Auth::id(),
            'action_type' => 'GENERATE_ACTIVATION_CODE',
            'description' => "Membuat kode aktivasi mobile untuk member {$member->member_code} ({$member->name})",
            'ip_address' => $request->ip(),
        ]);

        return back()->with('activation_code', $plainCode)
            ->with('activation_expires_at', now()->addHours(24)->translatedFormat('d M Y H:i'))
            ->with('success', "Kode aktivasi berhasil dibuat! Berikan kode ini ke member: {$plainCode} (Berlaku 24 jam).");
    }
}
