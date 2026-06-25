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
        Schema::table('business_loan_payment_transaction_summeries', function (Blueprint $table) {
           $table->integer('ref_no')->nullable()->after('capital_balance');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('business_loan_payment_transaction_summeries', function (Blueprint $table) {
            $table->dropColumn('ref_no');
        });
    }
};
