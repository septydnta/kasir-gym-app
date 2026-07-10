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
        Schema::create("shifts", function (Blueprint $table) {
            $table->id();
            $table
                ->foreignId("cashier_id")
                ->constrained("users")
                ->onDelete("cascade");
            $table->decimal("start_balance", 15, 2);
            $table->decimal("end_balance", 15, 2)->nullable();
            $table->decimal("expected_balance", 15, 2)->nullable();
            $table->datetime("start_time");
            $table->datetime("end_time")->nullable();
            $table->enum("status", ["open", "closed"])->default("open");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("shifts");
    }
};
