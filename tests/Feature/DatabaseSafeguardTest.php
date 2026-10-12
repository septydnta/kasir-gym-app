<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DatabaseSafeguardTest extends TestCase
{
    public function test_active_database_is_strictly_testing_database(): void
    {
        $activeDb = config('database.connections.' . config('database.default') . '.database');
        
        $this->assertSame('kasir_gym_testing', $activeDb);

        // Cetak nama database aktif (tanpa kredensial) untuk verifikasi
        fwrite(STDOUT, "\n[VERIFIKASI PENGAMAN] Database aktif: " . $activeDb . "\n");
    }
}
