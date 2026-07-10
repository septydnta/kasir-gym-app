<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Akun Admin (Akses Penuh & Analitik Dashboard)
        User::create([
            "name" => "Admin Hasya Gym",
            "email" => "admin@hasyagym.com",
            "password" => Hash::make("adminhasya123"), // Ganti dengan password yang aman saat deploy
            "role" => "admin",
        ]);

        // 2. Akun Kasir (Fokus Operasional Absensi & Penjualan)
        User::create([
            "name" => "Kasir Hasya Gym",
            "email" => "kasir@hasyagym.com",
            "password" => Hash::make("kasirhasya123"),
            "role" => "kasir",
        ]);
    }
}
