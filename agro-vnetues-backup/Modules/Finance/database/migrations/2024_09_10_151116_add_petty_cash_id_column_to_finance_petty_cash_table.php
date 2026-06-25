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
        Schema::table('finance_petty_cash', function (Blueprint $table) {
            $table->dropForeign('finance_petty_cash_bank_id_foreign');
            $table->dropColumn('bank_id');
            $table->unsignedBigInteger('petty_cash_gl_id')->nullable()->after('branch_id');
            $table->foreign('petty_cash_gl_id')->references('id')->on('finance_charts_of_accounts');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('finance_petty_cash', function (Blueprint $table) {
            
        });
    }
};
