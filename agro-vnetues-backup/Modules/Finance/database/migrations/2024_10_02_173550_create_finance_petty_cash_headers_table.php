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
        Schema::create('finance_petty_cash_headers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('from_branch_id')->nullable();
            $table->string('voucher_no');
            $table->unsignedBigInteger('petty_cash_gl_id');
            $table->string('description');
            $table->decimal('total_amount', 15, 2);
            $table->decimal('balance', 15, 2)->nullable();
            $table->tinyInteger('is_remberse')->default(0)->comment('0-not reimburse, 1-reimbursed');
            $table->integer('ref_no');
            $table->unsignedBigInteger('created_by');
            $table->date('created_date');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->date('updated_date')->nullable();
            $table->tinyInteger('approve_status')->nullable()->comment('null-pending, 0-reject, 1-approved');
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->date('approved_date')->nullable();
            $table->unsignedBigInteger('rejected_by')->nullable();
            $table->date('rejected_date')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->unsignedBigInteger('remberse_by')->nullable();
            $table->date('remberse_date')->nullable();
            $table->foreign('from_branch_id')->references('id')->on('branches');
            $table->foreign('petty_cash_gl_id')->references('id')->on('finance_charts_of_accounts');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('finance_petty_cash_headers');
    }
};
