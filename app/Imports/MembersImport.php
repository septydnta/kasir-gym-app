<?php

namespace App\Imports;

use App\Models\Member;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
use Illuminate\Support\Facades\Auth;

class MembersImport implements ToCollection, WithHeadingRow
{
    public $count = 0;

    /**
    * Helper untuk memparsing tanggal Excel (mendukung serial date & string date)
    */
    private function parseExcelDate($value)
    {
        if (empty($value)) return null;
        if (is_numeric($value)) {
            return ExcelDate::excelToDateTimeObject($value);
        }
        try {
            return Carbon::parse($value);
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
    * @param Collection $rows
    */
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            // Excel package will lowercase and snake_case headers by default
            $name = $row['nama_lengkap'] ?? null;
            $instagram = $row['akun_instagram'] ?? null;
            $age = isset($row['usia']) ? (int)$row['usia'] : 0;
            $packageName = $row['paket'] ?? null;
            $visits = isset($row['kunjungan']) ? (int)$row['kunjungan'] : 0;
            $renewals = isset($row['perpanjangan']) ? (int)$row['perpanjangan'] : 0;
            $activeUntilRaw = $row['masa_aktif'] ?? null;

            $isHarian = (strtoupper(trim($packageName)) === 'HARIAN') || empty($instagram);

            $isValid = false;
            if ($isHarian && !empty($name)) {
                $isValid = true;
            } elseif (!$isHarian && !empty($name) && !empty($instagram)) {
                $isValid = true;
            }

            // Validasi baris kosong / minimal kelayakan
            if ($isValid) {
                if ($isHarian) {
                    // --- LOGIKA HARIAN (HRN-0001, dst) ---
                    $lastHarian = Member::where("member_code", "like", "HRN-%")
                        ->orderBy("id", "desc")
                        ->first();
                        
                    if ($lastHarian) {
                        $parts = explode('-', $lastHarian->member_code);
                        $newNumber = ((int) end($parts)) + 1;
                    } else {
                        $newNumber = 1;
                    }
                    
                    $sequenceCode = str_pad($newNumber, 4, "0", STR_PAD_LEFT);
                    $memberCode = "HRN-" . $sequenceCode;

                    while (Member::where("member_code", $memberCode)->exists()) {
                        $newNumber++;
                        $sequenceCode = str_pad($newNumber, 4, "0", STR_PAD_LEFT);
                        $memberCode = "HRN-" . $sequenceCode;
                    }
                } else {
                    // --- LOGIKA BULANAN (MEM-INSTAGRAM-0001, dst) ---
                    $igPart = strtoupper(preg_replace('/[^a-zA-Z0-9]/', '', $instagram));
                    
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
                }

                // Simpan Member ke database
                $member = Member::create([
                    "name" => $name,
                    "instagram" => $instagram,
                    "member_code" => $memberCode,
                    "age" => $age,
                    "status" => "aktif",
                    "renewal_count" => $renewals,
                    "daily_visit_count" => $visits,
                ]);

                // Proses Integrasi Paket jika diisi
                if (!empty($packageName)) {
                    $package = \App\Models\MembershipPackage::where('name', 'like', trim($packageName))->first();
                    if (!$package) {
                        // Coba berdasarkan kategori
                        $categoryMap = str_replace(' ', '_', strtolower(trim($packageName)));
                        $package = \App\Models\MembershipPackage::where('category', 'like', $categoryMap)->first();
                    }

                    if ($package) {
                        // Tentukan Tanggal Kadaluarsa Terakhir
                        $activeUntil = null;
                        if ($activeUntilRaw) {
                            $parsed = $this->parseExcelDate($activeUntilRaw);
                            if ($parsed) {
                                $activeUntil = Carbon::instance($parsed);
                            }
                        }
                        if (!$activeUntil) {
                            $activeUntil = Carbon::now()->addDays($package->duration_days);
                        }

                        $cashierId = Auth::id() ?? \App\Models\User::first()->id ?? null;
                        $duration = $package->duration_days;

                        // Simpan seluruh riwayat transaksi sesuai jumlah perpanjangan (renewals + 1)
                        for ($i = 0; $i <= $renewals; $i++) {
                            // offsetDays dihitung mundur dari activeUntil akhir
                            $offsetDays = ($renewals - $i) * $duration;
                            $periodUntil = $activeUntil->copy()->subDays($offsetDays);
                            $periodFrom = $periodUntil->copy()->subDays($duration);

                            // Simpan Transaksi Finansial (Log Audit)
                            $tx = \App\Models\Transaction::create([
                                "cashier_id" => $cashierId,
                                "member_id" => $member->id,
                                "package_id" => $package->id,
                                "transaction_type" => "membership",
                                "total_amount" => $package->price,
                                "discount" => 0,
                                "payment_method" => "Tunai",
                                "cash_received" => $package->price,
                                "created_at" => $periodFrom,
                                "updated_at" => $periodFrom,
                            ]);

                            // Simpan Aktivasi Paket Member
                            \App\Models\MembershipTransaction::create([
                                "transaction_id" => $tx->id,
                                "member_id" => $member->id,
                                "package_id" => $package->id,
                                "amount_paid" => $package->price,
                                "active_from" => $periodFrom,
                                "active_until" => $periodUntil,
                                "bulan_iuran" => $periodUntil->format('m-Y'),
                                "is_loyalty_claim" => false,
                                "created_at" => $periodFrom,
                                "updated_at" => $periodFrom,
                            ]);
                        }
                    }
                }

                // Proses Pembuatan Riwayat Kunjungan
                if ($visits > 0) {
                    for ($i = 0; $i < $visits; $i++) {
                        \App\Models\Attendance::create([
                            "member_id" => $member->id,
                            "check_in_time" => Carbon::now()->subDays($i)->setHour(rand(8, 20))->setMinute(rand(0, 59)),
                        ]);
                    }
                }

                $this->count++;
            }
        }
    }
}
