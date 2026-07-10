<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table("members", function (Blueprint $table) {
            // Mengubah enum menjadi string biasa untuk mengakomodasi status 'grace_period'
            $table->string("status")->default("tidak aktif")->change();
        });
    }

    public function down(): void
    {
        Schema::table("members", function (Blueprint $table) {
            // Kembali ke enum bawaan (berisiko gagal di SQLite saat rollback, tapi untuk development)
            // $table->enum("status", ["aktif", "tidak aktif"])->default("tidak aktif")->change();
        });
    }
};
