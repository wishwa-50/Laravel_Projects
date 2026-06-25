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
        Schema::table('finance_other_payment_headers', function (Blueprint $table) {
            $table->string('voucher_no')->nullable()->after('id');
        });

        Schema::table('finance_supplier_payments', function (Blueprint $table) {
            $table->string('voucher_no')->nullable()->after('id');
        });

        Schema::table('finance_advance_payment', function (Blueprint $table) {
            $table->string('voucher_no')->nullable()->after('id');
        });

        Schema::table('finance_petty_cash_payments', function (Blueprint $table) {
            $table->string('voucher_no')->nullable()->after('id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('finance_other_payment_headers', function (Blueprint $table) {
            $table->dropColumn('voucher_no');
        });

        Schema::table('finance_supplier_payments', function (Blueprint $table) {
            $table->dropColumn('voucher_no');
        });

        Schema::table('finance_advance_payment', function (Blueprint $table) {
            $table->dropColumn('voucher_no');
        });

        Schema::table('finance_petty_cash_payments', function (Blueprint $table) {
            $table->dropColumn('voucher_no');
        });
    }
};
