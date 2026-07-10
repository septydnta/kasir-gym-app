<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SawCriteriaSeeder extends Seeder
{
    public function run(): void
    {
        DB::table("saw_criteria")->insert([
            [
                "code" => "C1",
                "name" => "Frekuensi Kehadiran",
                "weight" => 35.0,
                "type" => "benefit",
                "created_at" => now(),
                "updated_at" => now(),
            ],
            [
                "code" => "C2",
                "name" => "Jumlah Perpanjangan Paket",
                "weight" => 30.0,
                "type" => "benefit",
                "created_at" => now(),
                "updated_at" => now(),
            ],
            [
                "code" => "C3",
                "name" => "Lama Menjadi Member (Bulan)",
                "weight" => 20.0,
                "type" => "benefit",
                "created_at" => now(),
                "updated_at" => now(),
            ],
            [
                "code" => "C4",
                "name" => "Aktivitas Transaksi",
                "weight" => 15.0,
                "type" => "benefit",
                "created_at" => now(),
                "updated_at" => now(),
            ],
        ]);
    }
}
