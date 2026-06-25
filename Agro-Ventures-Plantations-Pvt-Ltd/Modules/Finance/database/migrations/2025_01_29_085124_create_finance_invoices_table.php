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
        Schema::create('finance_invoices', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('branch_id')->nullable();
            $table->string('invoice_no');
            $table->date('invoice_date');
            $table->date('due_date')->nullable();
            $table->unsignedBigInteger('customer_id');
            $table->foreign('customer_id')->references('id')->on('finance_customers');
            $table->decimal('tax_rate', 15, 2)->nullable();
            $table->decimal('total_fee', 15, 2);
            $table->decimal('tax', 15, 2)->nullable();
            $table->decimal('shipping_fee', 15, 2)->nullable();
            $table->decimal('total_qty', 15, 2);
            $table->decimal('total_amount', 15, 2);
            $table->unsignedBigInteger('tax_gl_id')->nullable();
            $table->foreign('tax_gl_id')->references('id')->on('finance_charts_of_accounts');
            $table->unsignedBigInteger('shipping_gl_id')->nullable();
            $table->foreign('shipping_gl_id')->references('id')->on('finance_charts_of_accounts');
            $table->text('description')->nullable();
            $table->string('ref_no');
            $table->enum('paid_status', ['pending', 'paid'])->default('pending');
            $table->decimal('paid_amount', 15, 2)->default(0);
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->tinyInteger('approve_status')->nullable()->comment('NULL-pending, 0-rejected, 1-approved, 2-returned');
            $table->string('approve_comment')->nullable();
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->dateTime('approved_at')->nullable();
            $table->unsignedBigInteger('rejected_by')->nullable();
            $table->dateTime('rejected_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('finance_invoices');
    }
};
