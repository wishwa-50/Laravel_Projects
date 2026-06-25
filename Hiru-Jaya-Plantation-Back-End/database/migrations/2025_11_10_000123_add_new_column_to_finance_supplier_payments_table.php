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
        Schema::table('finance_supplier_payments', function (Blueprint $table) {
            $table->decimal('advance_amount', 15, 2)->default(0)->after('cheque_print_name');
            $table->decimal('due_amount', 15, 2)->default(0)->after('advance_amount');
            $table->decimal('paid_amount', 15, 2)->default(0)->after('due_amount');
            $table->decimal('balance_amount', 15, 2)->default(0)->after('paid_amount');
            $table->dropColumn('amount');
            $table->unsignedBigInteger('bank_id')->nullable()->change();
            $table->unsignedBigInteger('gl_id')->nullable()->after('payment_method');
            $table->foreign('gl_id')->references('id')->on('finance_charts_of_accounts');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('finance_supplier_payments', function (Blueprint $table) {
            $table->dropColumn('advance_amount');
            $table->dropColumn('due_amount');
            $table->dropColumn('paid_amount');
            $table->dropColumn('balance_amount');
            $table->decimal('amount', 15, 2)->default(0)->after('cheque_print_name');
            $table->unsignedBigInteger('bank_id')->nullable(false)->change();
            $table->dropForeign(['gl_id']);
            $table->dropColumn('gl_id');
        });
    }
};
