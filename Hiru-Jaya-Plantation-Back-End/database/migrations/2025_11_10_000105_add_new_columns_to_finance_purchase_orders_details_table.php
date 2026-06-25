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
        Schema::table('finance_purchase_orders_details', function (Blueprint $table) {
            $table->string('description')->nullable()->after('item_id');
            $table->decimal('tax_amount', 15, 2)->nullable()->after('amount');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('finance_purchase_orders_details', function (Blueprint $table) {
            $table->dropColumn('description');
            $table->dropColumn('tax_amount');
        });
    }
};
