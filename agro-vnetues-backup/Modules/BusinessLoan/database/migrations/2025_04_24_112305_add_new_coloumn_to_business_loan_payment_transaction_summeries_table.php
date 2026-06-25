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
        Schema::table('business_loan_facility_charges', function (Blueprint $table) {
            $table->unsignedBigInteger('bank_id')->nullable()->after('facility_code');
            $table->unsignedBigInteger('account_id')->nullable()->after('bank_id');
            $table->foreign('bank_id')->references('id')->on('finance_charts_of_accounts');
            $table->foreign('account_id')->references('id')->on('finance_charts_of_accounts');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('business_loan_facility_charges', function (Blueprint $table) {
            $table->dropForeign(['bank_id']);
            $table->dropForeign(['account_id']);
            $table->dropColumn('bank_id');
            $table->dropColumn('account_id');
        });
    }
};
