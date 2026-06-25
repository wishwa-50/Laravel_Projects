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
            $table->tinyInteger('payment_method')->after('amount')->nullable()->comment('1-cash, 2-fund transfer, 3-cheque');
        });

        Schema::table('finance_supplier_payments', function (Blueprint $table) {
            $table->tinyInteger('payment_method')->after('amount')->nullable()->comment('1-cash, 2-fund transfer, 3-cheque');
        });

        Schema::table('finance_advance_payment', function (Blueprint $table) {
            $table->tinyInteger('payment_method')->after('amount')->nullable()->comment('1-cash, 2-fund transfer, 3-cheque');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {

    }
};
