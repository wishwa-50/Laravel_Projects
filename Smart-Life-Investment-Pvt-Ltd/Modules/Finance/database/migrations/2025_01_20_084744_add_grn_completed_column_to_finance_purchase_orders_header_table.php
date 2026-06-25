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
            $table->boolean('grn_completed')->default(false)->after('po_no');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('finance_purchase_orders_header', function (Blueprint $table) {
            $table->dropColumn('grn_completed');
        });
    }
};
