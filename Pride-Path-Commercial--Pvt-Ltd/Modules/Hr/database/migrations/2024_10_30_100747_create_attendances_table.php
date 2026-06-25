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
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_id');
            $table->date('attendance_date');
            $table->time('sign_in_time')->nullable();
            $table->time('sign_out_time')->nullable();
            $table->integer('work_hours')->nullable();
            $table->decimal('overtime',3,1)->nullable();
            $table->integer('late_minutes')->nullable();
            $table->enum('late_status', ['late'])->nullable();
            $table->integer('early_leaving')->nullable();
            $table->boolean('is_holiday')->nullable();
            $table->unsignedBigInteger('holiday_id')->nullable();
            $table->decimal('holiday_hours',3,1)->nullable();
            $table->boolean('is_offday')->nullable();
            $table->decimal('offday_hours',3,1)->nullable();
            $table->decimal('no_pay_hours',3,1)->nullable();
            $table->decimal('leave_hours',3,1)->nullable();
            $table->unsignedBigInteger('place_id')->nullable()->comment('1-office, 2-field');
            $table->unsignedBigInteger('shift_id')->nullable();
            $table->string('comment')->nullable();
            $table->unsignedBigInteger('company_id');
            $table->enum('status', ['pending', 'approved', 'rejected', 'no_pay', 'weekend', 'holiday', 'leave'])->default('pending');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->unsignedBigInteger('rejected_by')->nullable();
            $table->foreign('employee_id')->references('id')->on('employees');
            $table->foreign('shift_id')->references('id')->on('shifts');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
