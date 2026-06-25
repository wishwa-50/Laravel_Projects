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
        Schema::table('finance_other_payments', function (Blueprint $table) {
            $table->unsignedBigInteger('bank_account_id')->after('bank_id')->nullable();
            $table->foreign('bank_account_id')->references('id')->on('bank_accounts');
        });

        Schema::table('finance_supplier_payments', function (Blueprint $table) {
            $table->unsignedBigInteger('bank_account_id')->after('bank_id')->nullable();
            $table->foreign('bank_account_id')->references('id')->on('bank_accounts');
        });

        Schema::table('finance_advance_payment', function (Blueprint $table) {
            $table->unsignedBigInteger('bank_account_id')->after('bank_id')->nullable();
            $table->foreign('bank_account_id')->references('id')->on('bank_accounts');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('finance_other_payments', function (Blueprint $table) {
            
        });
    }
};
