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
        Schema::create("product_restocks", function (Blueprint $table) {
            $table->id();
            $table
                ->foreignId("product_id")
                ->constrained("products")
                ->onDelete("cascade");
            $table->integer("quantity");
            $table->date("expiry_date")->nullable();
            $table
                ->foreignId("admin_id")
                ->constrained("users")
                ->onDelete("cascade");
            $table->date("restock_date");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("product_restocks");
    }
};
