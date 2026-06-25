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
        Schema::create('business_loan_facility_details', function (Blueprint $table) {
            $table->id();
            $table->string('facility_code')->uniqid();
            $table->unsignedBigInteger('customer_id');
            $table->foreign('customer_id')->references('id')->on('customers');
            $table->unsignedBigInteger('product_id');
            $table->foreign('product_id')->references('id')->on('business_loan_products');
            $table->integer('period');
            $table->float('facility_amount', 11, 2);
            $table->float('agreed_amount', 11, 2)->default(0);
            $table->float('interest_amount', 11, 2)->default(0);
            $table->float('interest_rate', 8, 2);
            $table->float('no_installment', 11, 2);
            $table->float('capital_balance', 11, 2);
            $table->float('current_balance', 11, 2);
            $table->float('interest_balance', 11, 2)->default(0);
            $table->float('installment', 11, 2);
            $table->enum('repayment_type', ['weekly', 'monthly',]);
            $table->float('arrears_amount', 11, 2)->default(0);
            $table->float('default_arrears', 11, 2)->default(0);
            $table->date('due_date')->nullable();
            $table->date('inspection_date');
            $table->date('maturity_date')->nullable();
            $table->date('grunting_date')->nullable();
            $table->date('settled_date')->nullable();
            $table->float('od_rate', 8, 2);
            $table->float('over_payment', 11, 2)->default(0);
            $table->integer('due_installment_count')->default(0);
            $table->float('grace_period_arrears', 11, 2)->default(0);
            $table->integer('arrears_count')->nullable();
            $table->enum('facility_charges_status', ['pending', 'paid'])->default('pending');
            $table->enum('facility_status', ['pending', 'pending-cancel', 'reject-cancel', 'canceled', 'activated', 'matured', 'settled', 'write-off'])->default('pending');
            $table->enum('approved_status', ['pending', 'loan-verification', 'call-center', 'pm-approve', 'hoo-approve', 'bm-approve', 'rm-approve'])->default('pending');
            $table->unsignedBigInteger('created_by');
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
        Schema::dropIfExists('business_loan_facility_details');
    }
};
