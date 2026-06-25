<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('finance_other_receipt', function (Blueprint $table) {
            Schema::table('finance_other_receipt', function (Blueprint $table) {
                $table->tinyInteger('approve_status')->nullable()->comment('0-Rejected, 1-Approved')->after('updated_date');
            });
            $table->string('receipt_no')->after('id');
            $table->date('date')->after('receipt_no');
            $table->string('received_from')->nullable()->after('date');
            $table->enum('payment_method', ['cash', 'fund_transfer', 'cheque', 'card'])->nullable()->change();
            $table->dropForeign(['client_id']);
            $table->dropColumn('client_id');
            $table->dropColumn('amount');
            $table->decimal('outstanding_amount', 15, 2)->nullable()->after('gl_id');
            $table->decimal('paid_amount', 15, 2)->after('outstanding_amount');
            $table->decimal('balance_amount', 15, 2)->nullable()->after('paid_amount');
            $table->string('approve_comment')->nullable()->after('approve_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('finance_other_receipt', function (Blueprint $table) {
            $table->dropColumn('receipt_no');
            $table->dropColumn('date');
            $table->dropColumn('received_from');
            $table->tinyInteger('payment_method')->nullable(false)->change();
            $table->unsignedBigInteger('client_id')->nullable(false)->change();
            $table->foreign('client_id')->references('id')->on('finance_customers');
            $table->decimal('amount', 15, 2)->nullable(false)->change();
            $table->dropColumn('outstanding_amount');
            $table->dropColumn('paid_amount');
            $table->dropColumn('balance_amount');
            $table->dropColumn('approve_comment');
        });
    }
};
