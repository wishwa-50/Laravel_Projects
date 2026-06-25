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
        Schema::table('finance_petty_cash_reimbursement_headers', function (Blueprint $table) {
            $table->unsignedBigInteger('from_branch_id')->nullable()->after('voucher_no');
            $table->unsignedBigInteger('to_branch_id')->nullable()->after('from_branch_id');
            $table->unsignedBigInteger('bank_account_id')->nullable()->after('to_branch_id');
            $table->foreign('from_branch_id')->references('id')->on('branches');
            $table->foreign('to_branch_id')->references('id')->on('branches');
            $table->foreign('bank_account_id')->references('id')->on('bank_accounts');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('finance_petty_cash_reimbursement_headers', function (Blueprint $table) {
            //
        });
    }
};
