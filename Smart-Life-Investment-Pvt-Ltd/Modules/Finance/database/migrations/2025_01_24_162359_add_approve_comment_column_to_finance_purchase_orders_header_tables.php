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
        Schema::table('finance_purchase_orders_header', function (Blueprint $table) {
            $table->string('approve_comment')->nullable()->after('approved_date');
            $table->string('reject_comment')->nullable()->after('rejected_date');
        });

        Schema::table('finance_goods_received_note_header', function (Blueprint $table) {
            $table->string('approve_comment')->nullable()->after('approved_date');
            $table->string('reject_comment')->nullable()->after('rejected_date');
        });

        Schema::table('finance_goods_return_note_header', function (Blueprint $table) {
            $table->string('approve_comment')->nullable()->after('approved_date');
            $table->string('reject_comment')->nullable()->after('rejected_date');
        });

        Schema::table('finance_stock_adjust_in_header', function (Blueprint $table) {
            $table->string('approve_comment')->nullable()->after('approved_date');
            $table->string('reject_comment')->nullable()->after('rejected_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('finance_purchase_orders_header', function (Blueprint $table) {
            $table->dropColumn('approve_comment');
            $table->dropColumn('reject_comment');
        });

        Schema::table('finance_goods_received_note_header', function (Blueprint $table) {
            $table->dropColumn('approve_comment');
            $table->dropColumn('reject_comment');
        });

        Schema::table('finance_goods_return_note_header', function (Blueprint $table) {
            $table->dropColumn('approve_comment');
            $table->dropColumn('reject_comment');
        });

        Schema::table('finance_stock_adjust_in_header', function (Blueprint $table) {
            $table->dropColumn('approve_comment');
            $table->dropColumn('reject_comment');
        });
    }
};
