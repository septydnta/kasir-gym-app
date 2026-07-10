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
        Schema::create("package_price_histories", function (Blueprint $table) {
            $table->id();
            $table
                ->foreignId("package_id")
                ->constrained("membership_packages")
                ->onDelete("cascade");
            $table->decimal("old_price", 10, 2);
            $table->decimal("new_price", 10, 2);
            $table
                ->foreignId("changed_by")
                ->constrained("users")
                ->onDelete("cascade");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("package_price_histories");
    }
};
