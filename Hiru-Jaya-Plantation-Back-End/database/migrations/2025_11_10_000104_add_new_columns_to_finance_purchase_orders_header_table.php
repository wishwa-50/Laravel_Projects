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
            $table->date('po_date')->nullable()->after('po_no');
            $table->string('delivery_address')->nullable()->after('gl_id');
            $table->date('delivery_date')->nullable()->after('delivery_address');
            $table->unsignedBigInteger('terms_of_payment_id')->nullable()->after('delivery_date');
            $table->foreign('terms_of_payment_id')->references('id')->on('finance_terms_of_payments');
            $table->enum('currency', ['LKR', 'USD', 'EUR', 'GBP'])->nullable()->after('terms_of_payment_id');
            $table->unsignedBigInteger('shipping_method_id')->nullable()->after('currency');
            $table->foreign('shipping_method_id')->references('id')->on('finance_shipping_methods');
            $table->decimal('tax_rate', 15, 2)->nullable()->after('shipping_method_id');
            $table->decimal('total_cost', 15, 2)->nullable()->after('tax_rate');
            $table->decimal('shipping_cost', 15, 2)->nullable()->after('total_cost');
            $table->decimal('tax', 15, 2)->nullable()->after('shipping_cost');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('finance_purchase_orders_header', function (Blueprint $table) {
            $table->dropColumn('po_date');
            $table->dropColumn('delivery_address');
            $table->dropColumn('delivery_date');
            $table->dropForeign(['terms_of_payment_id']);
            $table->dropColumn('terms_of_payment_id');
            $table->dropColumn('currency');
            $table->dropForeign(['shipping_method_id']);
            $table->dropColumn('shipping_method_id');
            $table->dropColumn('tax_rate');
            $table->dropColumn('total_cost');
            $table->dropColumn('shipping_cost');
            $table->dropColumn('tax');
        });
    }
};
