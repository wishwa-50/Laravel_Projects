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
            $table->dropColumn('bill_date');
            $table->string('grn_no')->nullable()->after('branch_id');
            $table->date('grn_date')->nullable()->after('grn_no');
            $table->decimal('tax_rate', 15, 2)->nullable()->after('reference');
            $table->decimal('total_cost', 15, 2)->nullable()->after('tax_rate');
            $table->decimal('shipping_cost', 15, 2)->nullable()->after('total_cost');
            $table->decimal('tax', 15, 2)->nullable()->after('shipping_cost');
            $table->unsignedBigInteger('tax_gl_id')->nullable()->after('tax');
            $table->foreign('tax_gl_id')->references('id')->on('finance_charts_of_accounts');
            $table->unsignedBigInteger('shipping_gl_id')->nullable()->after('tax_gl_id');
            $table->foreign('shipping_gl_id')->references('id')->on('finance_charts_of_accounts');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('finance_goods_received_note_header', function (Blueprint $table) {
            $table->date('bill_date')->nullable()->after('reference');
            $table->dropColumn('grn_no');
            $table->dropColumn('grn_date');
            $table->dropColumn('tax_rate');
            $table->dropColumn('total_cost');
            $table->dropColumn('shipping_cost');
            $table->dropColumn('tax');
        });
    }
};
