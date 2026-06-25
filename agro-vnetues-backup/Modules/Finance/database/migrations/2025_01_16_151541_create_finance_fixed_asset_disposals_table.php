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
        Schema::create('finance_fixed_asset_disposals', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('branch_id')->nullable();
            $table->foreign('branch_id')->references('id')->on('branches');
            $table->unsignedBigInteger('fixed_asset_id');
            $table->foreign('fixed_asset_id')->references('id')->on('finance_fixed_asset');
            $table->date('disposal_date');
            $table->decimal('disposal_amount', 15, 2);
            $table->enum('disposal_type', ['sold', 'donated', 'write_off']);
            $table->text('disposal_reason');
            $table->unsignedBigInteger('bank_id')->nullable();
            $table->foreign('bank_id')->references('id')->on('banks');
            $table->unsignedBigInteger('bank_account_id')->nullable();
            $table->foreign('bank_account_id')->references('id')->on('bank_accounts');
            $table->enum('sold_method', ['cash', 'bank'])->nullable();
            $table->unsignedBigInteger('sold_gl_id')->nullable();
            $table->foreign('sold_gl_id')->references('id')->on('finance_charts_of_accounts');
            $table->unsignedBigInteger('donation_expense_gl_id')->nullable();
            $table->foreign('donation_expense_gl_id')->references('id')->on('finance_charts_of_accounts');
            $table->unsignedBigInteger('loss_on_disposal_gl_id')->nullable();
            $table->foreign('loss_on_disposal_gl_id')->references('id')->on('finance_charts_of_accounts');
            $table->tinyInteger('approve_status')->nullable()->comment('0-Rejected, 1-Approved');
            $table->integer('ref_no')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->unsignedBigInteger('rejected_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->dateTime('approved_at')->nullable();
            $table->dateTime('rejected_at')->nullable();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('finance_fixed_asset_disposals');
    }
};
