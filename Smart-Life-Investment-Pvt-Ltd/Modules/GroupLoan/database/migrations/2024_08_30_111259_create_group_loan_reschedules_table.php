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
        Schema::create('group_loan_reschedules', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('facility_id');
            $table->foreign('facility_id')->references('id')->on('group_loan_facility_details');
            $table->unsignedBigInteger('customer_id');
            $table->foreign('customer_id')->references('id')->on('customers');
            $table->float('total_paid', 11, 2)->default(0);
            $table->float('paid_capital', 11, 2)->default(0);
            $table->float('paid_interest', 11, 2)->default(0);
            $table->float('paid_default', 11, 2)->default(0);
            $table->float('areas_amount', 11, 2)->default(0);
            $table->float('balance_amount', 11, 2)->default(0);
            $table->float('future_capital', 11, 2)->default(0);
            $table->float('future_interest', 11, 2)->default(0);
            $table->string('facility_status');
            $table->float('re_schedule_rate', 11, 2)->default(0);
            $table->unsignedBigInteger('re_schedule_period_id');
            $table->foreign('re_schedule_period_id')->references('id')->on('loan_periods');
            $table->float('schedule_facility_amount', 11, 2)->default(0);
            $table->float('schedule_facility_installment', 11, 2)->default(0);
            $table->integer('no_of_installments')->default(0);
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
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('group_loan_reschedules');
    }
};
