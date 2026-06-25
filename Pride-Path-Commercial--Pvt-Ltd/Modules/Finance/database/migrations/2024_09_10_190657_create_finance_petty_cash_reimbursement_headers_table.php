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
        Schema::create('finance_petty_cash_reimbursement_headers', function (Blueprint $table) {
            $table->id();
            $table->string('voucher_no');
            $table->decimal('total_amount', 15,2);
            $table->integer('created_by')->unsigned();
            $table->dateTime('created_date');
            $table->integer('updated_by')->unsigned()->nullable();
            $table->dateTime('updated_date')->nullable();
            $table->tinyInteger('approve_status')->nullable()->comment('null-pending, 1-approved, 0-rejected');
            $table->integer('approved_by')->unsigned()->nullable();
            $table->dateTime('approved_date')->nullable();
            $table->integer('rejected_by')->unsigned()->nullable();
            $table->dateTime('rejected_date')->nullable();
            $table->integer('deleted_by')->unsigned()->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('finance_petty_cash_reimbursement_headers');
    }
};
