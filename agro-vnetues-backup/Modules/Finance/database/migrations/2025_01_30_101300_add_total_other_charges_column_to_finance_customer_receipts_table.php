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
        Schema::table('finance_customer_receipts', function (Blueprint $table) {
            $table->decimal('invoice_paid_amount', 15, 2)->nullable()->after('outstanding_amount');
            $table->decimal('other_charges_amount', 15, 2)->nullable()->after('invoice_paid_amount');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('finance_customer_receipts', function (Blueprint $table) {
            $table->dropColumn('invoice_paid_amount');
            $table->dropColumn('other_charges_amount');
        });
    }
};
