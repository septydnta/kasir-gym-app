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
        Schema::table("members", function (Blueprint $table) {
            $table->renameColumn("phone_number", "instagram");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table("members", function (Blueprint $table) {
            $table->renameColumn("instagram", "phone_number");
        });
    }
};
