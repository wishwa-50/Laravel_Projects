<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('business_loan_payment_cancels', function (Blueprint $table) {
            $table->dateTime('cancel_date')->after('approved_user_id')->nullable();
            $table->foreignId('cash_register_id')->nullable()->constrained('cash_registers')->after('id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('business_loan_payment_cancels', function (Blueprint $table) {
            $table->dropColumn('cancel_date');
            $table->dropColumn('cash_register_id');
        });
    }
};
