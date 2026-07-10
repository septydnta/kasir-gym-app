<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Member;
use App\Models\Attendance;
use App\Models\Shift;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class CashierAttendanceController extends Controller
{
    public function index(\Illuminate\Http\Request $request)
        {
            // Pastikan shift masih buka
            $activeShift = Shift::where("cashier_id", Auth::id())
                ->where("status", "open")
                ->first();

            if (!$activeShift) {
                return redirect()
                    ->route("kasir.dashboard")
                    ->with(
                        "error",
                        "Silakan buka shift terlebih dahulu untuk melayani absensi!",
                    );
            }

            // Variabel penampung untuk pencarian
            $searchedMember = null;
            $memberHistory = collect();
            $isPackageActive = false;
            $activeUntil = null;
            $kunjunganBulanIni = 0;

            // Logika Pencarian Member
            if ($request->has('search_code') && $request->search_code != '') {
                $input = trim($request->search_code);

                // Filter hanya member bulanan (MEM-)
                $query = Member::where("member_code", "like", "MEM-%")
                    ->with([
                        'attendances' => function($q) {
                            $q->orderBy('check_in_time', 'desc');
                        },
                        'membershipTransactions' => function($q) {
                            $q->orderBy('active_until', 'desc');
                        }
                    ]);

                // 1. SMART SEARCH (Hanya ketik angka unik di belakang ID)
                if (is_numeric($input)) {
                    $query->where("member_code", "like", "%-{$input}");
                } 
                // 2. SEARCH BY NAME, INSTAGRAM, OR FULL MEMBER CODE
                else {
                    $query->where(function($q) use ($input) {
                        $q->where("name", "like", "%{$input}%")
                          ->orWhere("instagram", "like", "%{$input}%")
                          ->orWhere("member_code", "like", "%{$input}%");
                    });
                }

                $searchedMember = $query->first();

                if ($searchedMember) {
                    // Ambil 5 riwayat terakhir
                    $memberHistory = $searchedMember->attendances->take(5);
                    // Hitung kunjungan bulan ini
                    $kunjunganBulanIni = $searchedMember->attendances->where('check_in_time', '>=', Carbon::now()->startOfMonth())->count();
                    // Cek status paket terbaru
                    $latestTx = $searchedMember->membershipTransactions->first();
                    if ($latestTx) {
                        $activeUntil = $latestTx->active_until;
                        if (Carbon::today()->lte(Carbon::parse($latestTx->active_until))) {
                            $isPackageActive = true;
                        }
                    }
                } else {
                    // Jika tidak ditemukan
                    session()->now('error', 'Member "' . $input . '" tidak ditemukan atau bukan member bulanan!');
                }
            }

            // Ambil data check-in hari ini secara realtime
            $todayAttendances = Attendance::with("member")
                ->whereDate("check_in_time", Carbon::today())
                ->orderBy("check_in_time", "desc")
                ->get();

            return view("kasir.attendance.index", compact(
                "todayAttendances",
                "searchedMember",
                "memberHistory",
                "isPackageActive",
                "activeUntil",
                "kunjunganBulanIni"
            ));
        }
    public function store(Request $request)
    {
        $request->validate([
            "member_code" => "required|string",
        ]);

        $input = trim($request->member_code);

        // Gunakan Logika Smart Search yang sama dengan Index
        $query = Member::where("member_code", "like", "MEM-%");

        if (is_numeric($input)) {
            $query->where("member_code", "like", "%-{$input}");
        } else {
            $query->where(function($q) use ($input) {
                $q->where("name", "like", "%{$input}%")
                  ->orWhere("instagram", "like", "%{$input}%")
                  ->orWhere("member_code", "like", "%{$input}%");
            });
        }

        $member = $query->first();

        if (!$member) {
            return back()->with(
                "error",
                "Data tidak ditemukan! Tidak ada member bulanan dengan identitas: " .
                    $input,
            );
        }

        if ($member->status != "aktif") {
            return back()->with(
                "error",
                "Status keanggotaan " .
                    $member->name .
                    " saat ini TIDAK AKTIF!",
            );
        }

        // Cek riwayat paket terakhir member
        $latestTx = $member
            ->membershipTransactions()
            ->orderBy("active_until", "desc")
            ->first();
        $isPackageActive = false;

        if ($latestTx && Carbon::today()->lte(Carbon::parse($latestTx->active_until))) {
            $isPackageActive = true;
            $message =
                "Absensi Berhasil! Masa aktif paket " .
                $member->name .
                " masih berlaku s/d " .
                Carbon::parse($latestTx->active_until)->translatedFormat(
                    "d F Y",
                );
        } else {
            $message =
                "Absensi Dicatat, NAMUN masa aktif paket " .
                $member->name .
                " telah HABIS! Mohon arahkan untuk memperpanjang membership.";
            session(['expired_member_id' => $member->id]);
        }

        // Simpan data kehadiran ke database
        Attendance::create([
            "member_id" => $member->id,
            // check_in_time otomatis diisi oleh database berkat ->useCurrent() di migration Anda
        ]);

        // Hitung total kunjungan pelanggan ini (setelah absensi barusan disimpan)
        $totalKunjungan = Attendance::where("member_id", $member->id)->count();

        $infoKunjungan =
            " | Total kunjungan tercatat: " . $totalKunjungan . " kali.";

        if ($latestTx && Carbon::today()->lte(Carbon::parse($latestTx->active_until))) {
            $isPackageActive = true;
            $message =
                "Absensi Berhasil! Masa aktif paket " .
                $member->name .
                " s/d " .
                Carbon::parse($latestTx->active_until)->translatedFormat(
                    "d M Y",
                ) .
                $infoKunjungan;
        } else {
            $message =
                "Absensi Dicatat, NAMUN masa aktif paket " .
                $member->name .
                " telah HABIS!" .
                $infoKunjungan;
            session(['expired_member_id' => $member->id]);
        }

        // Berikan warna notifikasi berbeda tergantung status paket
        if ($isPackageActive) {
            return back()->with("success", $message);
        } else {
            return back()->with("warning", $message);
        }
    }
}
