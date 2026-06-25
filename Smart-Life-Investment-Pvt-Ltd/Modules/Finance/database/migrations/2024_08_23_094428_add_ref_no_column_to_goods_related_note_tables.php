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
        Schema::table('finance_goods_received_note_header', function (Blueprint $table) {
            $table->integer('ref_no')->nullable()->after('total_amount');
        });

        Schema::table('finance_goods_return_note_header', function (Blueprint $table) {
            $table->integer('ref_no')->nullable()->after('total_amount');
        });

        Schema::table('finance_goods_transfer_note_header', function (Blueprint $table) {
            $table->integer('ref_no')->nullable()->after('total_amount');
        });

        Schema::table('finance_purchase_orders_header', function (Blueprint $table) {
            $table->integer('ref_no')->nullable()->after('total_amount');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {

    }
};
