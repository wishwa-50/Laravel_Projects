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
        Schema::table('finance_products', function (Blueprint $table) {
            $table->unsignedBigInteger('inventory_gl_id')->nullable()->after('unit_type');
            $table->foreign('inventory_gl_id')->references('id')->on('finance_charts_of_accounts');
            $table->unsignedBigInteger('cogs_gl_id')->nullable()->after('inventory_gl_id');
            $table->foreign('cogs_gl_id')->references('id')->on('finance_charts_of_accounts');
            $table->unsignedBigInteger('sales_gl_id')->nullable()->after('cogs_gl_id');
            $table->foreign('sales_gl_id')->references('id')->on('finance_charts_of_accounts');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('finance_products', function (Blueprint $table) {});
    }
};
