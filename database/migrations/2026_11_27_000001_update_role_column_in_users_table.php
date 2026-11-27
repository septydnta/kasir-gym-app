<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Mengubah enum menjadi string agar mendukung role 'owner' secara lintas database.
            $table->string('role')->default('kasir')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Tidak dikembalikan ke enum karena data role 'owner' mungkin sudah tersimpan.
    }
};
