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
        Schema::create('personal_loan_settlement_and_rebates', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('facility_id');
            $table->foreign('facility_id')->references('id')->on('personal_loan_facility_details');
            $table->date('granting_date')->nullable();
            $table->float('due_count', 11, 2)->default(0);
            $table->float('facility_amount', 11, 2)->default(0);
            $table->float('intrest_rate', 11, 2)->default(0);
            $table->integer('period')->default(0);
            $table->float('installment_amount', 11, 2)->default(0);
            $table->float('interest_amount', 11, 2)->default(0);
            $table->float('total_paid_amount', 11, 2)->default(0);
            $table->float('total_paid_capital', 11, 2)->default(0);
            $table->float('total_paid_interest', 11, 2)->default(0);
            $table->float('total_paid_default', 11, 2)->default(0);
            $table->float('total_areas', 11, 2)->default(0);
            $table->float('loan_balance_amount', 11, 2)->default(0);
            $table->float('future_interest', 11, 2)->default(0);
            $table->string('loan_status')->nullable();
            $table->float('rebate', 11, 2)->default(0);
            $table->float('deduction_amount', 11, 2)->default(0);
            $table->float('new_loan_balance', 11, 2)->default(0);
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->string('request_ip')->nullable();
            $table->string('approved_ip')->nullable();
            $table->longText('request_remark')->nullable();
            $table->longText('approved_remark')->nullable();
            $table->unsignedBigInteger('requested_user_id')->nullable();
            $table->foreign('requested_user_id')->references('id')->on('users');
            $table->unsignedBigInteger('approved_user_id')->nullable();
            $table->foreign('approved_user_id')->references('id')->on('users')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->foreign('created_by')->references('id')->on('users');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('updated_by')->references('id')->on('users');
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->foreign('deleted_by')->references('id')->on('users');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personal_loan_settlement_and_rebates');
    }
};
