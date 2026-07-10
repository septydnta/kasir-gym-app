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
        Schema::create("membership_transactions", function (Blueprint $table) {
            $table->id();
            $table
                ->foreignId("transaction_id")
                ->constrained("transactions")
                ->onDelete("cascade");
            $table
                ->foreignId("member_id")
                ->constrained("members")
                ->onDelete("cascade");
            $table
                ->foreignId("package_id")
                ->constrained("membership_packages")
                ->onDelete("cascade");
            $table->decimal("amount_paid", 10, 2)->default(0.0);
            $table->date("active_from");
            $table->date("active_until");
            $table->string("bulan_iuran")->nullable();
            $table->boolean("is_loyalty_claim")->default(false);
            $table->integer("queue_number")->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("membership_transactions");
    }
};
