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
        Schema::create("members", function (Blueprint $table) {
            $table->id();
            // Kolom biodata dipindah langsung ke sini
            $table->string("name");
            $table->string("phone_number"); // Wajib ada untuk generate 4 digit member_code
            $table->string("member_code")->unique();
            $table->integer("age");
            $table
                ->enum("status", ["aktif", "tidak aktif"])
                ->default("tidak aktif");
            $table->integer("renewal_count")->default(0);
            $table->integer("daily_visit_count")->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("members");
    }
};
