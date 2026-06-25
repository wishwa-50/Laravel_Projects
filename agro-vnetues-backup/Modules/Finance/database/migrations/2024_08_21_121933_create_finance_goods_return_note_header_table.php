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
        Schema::create('finance_goods_return_note_header', function (Blueprint $table) {
            $table->id();
            $table->string('bill_no', 100);
            $table->unsignedBigInteger('branch_id')->nullable(true);
            $table->unsignedBigInteger('supplier_id');
            $table->unsignedBigInteger('grn_should_return');
            $table->unsignedBigInteger('gl_account_credit')->nullable(true);
            $table->string('reference', 200);
            $table->string('reason', 200)->nullable(true);
            $table->integer('total_qty');
            $table->decimal('total_amount', 15, 2);
            $table->integer('created_by')->unsigned();
            $table->dateTime('created_date');
            $table->integer('updated_by')->nullable(true);
            $table->dateTime('updated_date')->nullable(true);
            $table->integer('approved_by')->nullable(true);
            $table->dateTime('approved_date')->nullable(true);
            $table->integer('rejected_by')->nullable(true);
            $table->dateTime('rejected_date')->nullable(true);
            $table->integer('deleted_by')->nullable(true);
            $table->softDeletes();
            $table->timestamps();
            $table->foreign('branch_id')->references('id')->on('branches');
            $table->foreign('supplier_id')->references('id')->on('finance_suppliers');
            $table->foreign('grn_should_return')->references('id')->on('finance_goods_received_note_header');
            $table->foreign('gl_account_credit')->references('id')->on('finance_charts_of_accounts');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('finance_goods_return_note_header');
    }
};
