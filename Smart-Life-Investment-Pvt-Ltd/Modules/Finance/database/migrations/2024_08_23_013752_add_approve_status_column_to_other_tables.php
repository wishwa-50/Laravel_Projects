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
            $table->tinyInteger('approve_status')->nullable()->comment('0-Rejected, 1-Approved')->after('updated_date');
            $table->string('approve_comment')->nullable()->after('approve_status');
        });

        Schema::table('finance_other_payments', function (Blueprint $table) {
            $table->tinyInteger('approve_status')->nullable()->comment('0-Rejected, 1-Approved')->after('updated_date');
            $table->string('approve_comment')->nullable()->after('approve_status');
        });

        Schema::table('finance_other_receipt', function (Blueprint $table) {
            $table->tinyInteger('approve_status')->nullable()->comment('0-Rejected, 1-Approved')->after('updated_date');
        });

        Schema::table('finance_petty_cash', function (Blueprint $table) {
            $table->tinyInteger('approve_status')->nullable()->comment('0-Rejected, 1-Approved')->after('updated_date');
        });

        Schema::table('finance_advance_payment', function (Blueprint $table) {
            $table->tinyInteger('approve_status')->nullable()->comment('0-Rejected, 1-Approved')->after('updated_date');
            $table->string('approve_comment')->nullable()->after('approve_status');
        });

        Schema::table('finance_supplier_payments', function (Blueprint $table) {
            $table->tinyInteger('approve_status')->nullable()->comment('0-Rejected, 1-Approved')->after('updated_date');
            $table->string('approve_comment')->nullable()->after('approve_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {}
};
