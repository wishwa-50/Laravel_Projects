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
        Schema::create('business_loan_reminder_letters', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('facility_id');
            $table->unsignedBigInteger('inactive_user')->nullable();
            $table->foreign('facility_id')->references('id')->on('business_loan_facility_details');
            $table->float('total_arrears_amount', 11, 2)->default(0);
            $table->float('default_arrears_amount', 11, 2)->default(0);
            $table->float('loan_balance', 11, 2)->default(0);
            $table->date('issue_date');
            $table->date('inactive_date')->nullable();
            $table->enum('status', ['pending', 'issued', 'inactivated'])->nullable();
            $table->enum('reminder_type', ['reminder_1', 'reminder_2', 'reminder_3', 'termination'])->nullable();
            $table->foreign('inactive_user')->references('id')->on('users');
            $table->string('ip')->nullable();
            $table->longText('comment')->nullable();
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
        Schema::dropIfExists('business_loan_reminder_letters');
    }
};
