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
            $table->string('fund_transfer_to')->nullable()->after('payment_method');
        });

        Schema::table('finance_supplier_payments', function (Blueprint $table) {
            $table->string('fund_transfer_to')->nullable()->after('payment_method');
        });

        Schema::table('finance_advance_payment', function (Blueprint $table) {
            $table->string('fund_transfer_to')->nullable()->after('payment_method');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('finance_other_payments', function (Blueprint $table) {
            //
        });
    }
};
