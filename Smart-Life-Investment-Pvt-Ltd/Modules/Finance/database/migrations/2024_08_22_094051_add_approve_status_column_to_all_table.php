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
        Schema::table('finance_credit_debit_note_header', function (Blueprint $table) {
            $table->tinyInteger('approve_status')->nullable()->comment('0-Rejected, 1-Approved')->after('updated_date');
        });
        Schema::table('finance_journal_entries_header', function (Blueprint $table) {
            $table->tinyInteger('approve_status')->nullable()->comment('0-Rejected, 1-Approved')->after('updated_date');
        });
        Schema::table('finance_purchase_orders_header', function (Blueprint $table) {
            $table->tinyInteger('approve_status')->nullable()->comment('0-Rejected, 1-Approved')->after('updated_date');
        });
        Schema::table('finance_goods_received_note_header', function (Blueprint $table) {
            $table->tinyInteger('approve_status')->nullable()->comment('0-Rejected, 1-Approved')->after('updated_date');
        });
        Schema::table('finance_goods_return_note_header', function (Blueprint $table) {
            $table->tinyInteger('approve_status')->nullable()->comment('0-Rejected, 1-Approved')->after('updated_date');
        });
        Schema::table('finance_goods_transfer_note_header', function (Blueprint $table) {
            $table->tinyInteger('approve_status')->nullable()->comment('0-Rejected, 1-Approved')->after('updated_date');
            $table->text('approve_comment')->nullable()->after('approve_status');
        });
        Schema::table('finance_stock_adjust_in_header', function (Blueprint $table) {
            $table->tinyInteger('approve_status')->nullable()->comment('0-Rejected, 1-Approved')->after('updated_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    }
};
