<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('business_loan_pos_payments', function (Blueprint $table) {
            DB::statement("ALTER TABLE business_loan_pos_payments MODIFY COLUMN status ENUM('approved', 'pending', 'pending_rejection', 'rejected') NOT NULL DEFAULT 'pending'");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('business_loan_pos_payments', function (Blueprint $table) {
            DB::statement("ALTER TABLE business_loan_pos_payments MODIFY COLUMN status ENUM('approved', 'pending', 'rejected') NOT NULL DEFAULT 'pending'");
        });
    }
};
