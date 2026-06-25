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
        Schema::table('finance_stock_adjust_in_header', function (Blueprint $table) {
            $table->unsignedBigInteger('supplier_id')->nullable()->after('branch_id');
            $table->foreign('supplier_id')->references('id')->on('finance_suppliers');
        });

        Schema::table('finance_goods_transfer_note_header', function (Blueprint $table) {
            $table->unsignedBigInteger('supplier_id')->nullable()->after('to_branch_id');
            $table->foreign('supplier_id')->references('id')->on('finance_suppliers');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('finance_stock_adjust_in_header', function (Blueprint $table) {
            $table->dropForeign(['supplier_id']);
            $table->dropColumn('supplier_id');
        });

        Schema::table('finance_goods_transfer_note_header', function (Blueprint $table) {
            $table->dropForeign(['supplier_id']);
            $table->dropColumn('supplier_id');
        });
    }
};
