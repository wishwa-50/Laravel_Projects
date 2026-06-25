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
        Schema::table('finance_bank_transfers', function (Blueprint $table) {
            $table->unsignedBigInteger('from_bank_account_id')->nullable()->after('from_bank_id');
            $table->unsignedBigInteger('to_bank_account_id')->nullable()->after('to_bank_id');
            $table->foreign('from_bank_account_id')->references('id')->on('bank_accounts');
            $table->foreign('to_bank_account_id')->references('id')->on('bank_accounts');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('finance_bank_transfers', function (Blueprint $table) {
            
        });
    }
};
