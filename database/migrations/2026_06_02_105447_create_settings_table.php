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
        Schema::create("settings", function (Blueprint $table) {
            $table->id();
            $table->string("gym_name")->default("Hasya Gym");
            $table->string("gym_logo")->nullable();
            $table->text("gym_address")->nullable();
            $table->string("gym_phone")->nullable();
            $table->text("receipt_footer")->nullable();
            $table->decimal("tax_percentage", 5, 2)->default(0.0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("settings");
    }
};
