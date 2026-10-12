<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CashierMemberController extends Controller
{
    public function create()
    {
        // Tarik data paket dari database, pisahkan antara Harian (1 Hari) dan Bulanan (> 1 Hari)
        $packagesHarian = \App\Models\MembershipPackage::where(
            "duration_days",
            "<=",
            1,
        )->get();
        $packagesBulanan = \App\Models\MembershipPackage::where(
            "duration_days",
            ">",
            1,
        )->get();

        return view(
            "kasir.members.create",
            compact("packagesHarian", "packagesBulanan"),
        );
    }
    public function index(\Illuminate\Http\Request $request)
    {
        $search = $request->get("search");

        // Tarik data member, jika ada kata kunci pencarian, lakukan filter
        $members = \App\Models\Member::withCount('attendances')->when($search, function ($query) use (
            $search,
        ) {
            $query
                ->where("name", "like", "%{$search}%")
                ->orWhere("member_code", "like", "%{$search}%")
                ->orWhere("instagram", "like", "%{$search}%");
        })
            ->orderBy("created_at", "desc")
            ->get();

        return view("kasir.members.index", compact("members", "search"));
    }

    // Menampilkan profil detail dan riwayat (Rapor) pelanggan
    // Menampilkan profil detail dan riwayat (Rapor) pelanggan untuk Kasir
    public function show(\App\Models\Member $member)
    {
        // 1. Tarik data absensi dan transaksi
        $member->load([
            "attendances" => function ($query) {
                $query->orderBy("check_in_time", "desc");
            },
            "membershipTransactions" => function ($query) {
                $query->orderBy("created_at", "desc")->with("package");
            },
        ]);

        $totalKunjungan = $member->attendances->count();

        // ==========================================
        // 2. LOGIKA PERHITUNGAN SPK (KHUSUS KASIR)
        // ==========================================
        $rankingsMap = \App\Services\SPKService::getRankings();
        
        $memberScore = 0;
        $memberRank = 0;
        if (isset($rankingsMap[$member->id])) {
            $memberScore = $rankingsMap[$member->id]['score'];
            $rankingsKeys = array_keys($rankingsMap);
            $memberRank = array_search($member->id, $rankingsKeys) + 1;
        }

        return view(
            "kasir.members.show",
            compact("member", "totalKunjungan", "memberRank", "memberScore"),
        );
    }
    public function store(Request $request)
    {
        $request->validate([
            "name" => "required|string|max:255",
            "member_type" => "required|in:harian,bulanan",
            "instagram" => "required_if:member_type,bulanan",
            "age" => "required_if:member_type,bulanan",
            "package_id" => "required", // Pastikan paket ikut divalidasi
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
            // Simpan pendaftaran member harian di session secara temporer
            session(['pending_harian_member' => [
                'name' => $request->name,
                'package_id' => $request->package_id
            ]]);

            return redirect()
                ->route("kasir.pos.index", [
                    "auto_package_id" => $request->package_id,
                ])
                ->with(
                    "success",
                    "Pendaftaran tiket harian '" . $request->name . "' berhasil! Silakan proses pembayaran untuk mencetak struk.",
                );
        }

        // --- LOGIKA BULANAN (MEM-INSTAGRAM-SEQUENCE) ---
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

        // Simpan member bulanan langsung ke database
        $newMember = Member::create([
            "name" => $request->name,
            "instagram" => $instagram,
            "member_code" => $memberCode,
            "age" => $age,
            "status" => "aktif",
            "daily_visit_count" => 1,
        ]);

        \App\Models\Attendance::create([
            "member_id" => $newMember->id,
            "check_in_time" => \Carbon\Carbon::now(),
        ]);

        // Kirim Query Parameters ID Member dan ID Paket ke Halaman POS untuk pembayaran
        return redirect()
            ->route("kasir.pos.index", [
                "auto_member_id" => $newMember->id,
                "auto_package_id" => $request->package_id,
            ])
            ->with(
                "success",
                "Member berhasil didaftarkan dengan ID: " .
                    $memberCode .
                    ". Silakan proses pembayarannya.",
            );
    }

    public function storeTiketHarian(Request $request)
    {
        $member = \App\Models\Member::findOrFail($request->member_id);

        // Increment kunjungan
        $member->increment("daily_visit_count");

        // Simpan Absensi
        \App\Models\Attendance::create([
            "member_id" => $member->id,
            "check_in_time" => \Carbon\Carbon::now(),
        ]);

        return redirect()
            ->route("kasir.pos.harian")
            ->with("success", "Tiket berhasil dijual dan kunjungan tercatat!");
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
