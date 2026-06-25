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
        Schema::create('salaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees');
            $table->foreignId('company_id')->constrained('companies');
            $table->string('year');
            $table->integer('month');
            $table->decimal('basic_salary', 10, 2);
            $table->integer('working_hours');
            $table->integer('work_hours');
            $table->decimal('fixed_additions_total', 10, 2)->nullable();
            $table->decimal('variable_additions_total', 10, 2)->nullable();
            $table->decimal('epf_contribution_employee', 10, 2);
            $table->decimal('epf_contribution_employer', 10, 2);
            $table->decimal('etf_contribution_employer', 10, 2);
            $table->decimal('fixed_deductions_total', 10, 2)->nullable();
            $table->decimal('variable_deductions_total', 10, 2)->nullable();
            $table->decimal('no_pay', 10, 2)->nullable();
            $table->decimal('loan', 10, 2)->nullable();
            $table->decimal('overtime_pay', 10, 2)->nullable();
            $table->decimal('bonus', 10, 2)->nullable();
            $table->decimal('holiday_pay', 10, 2)->nullable();
            $table->decimal('leave_deduction', 10, 2)->nullable();
            $table->decimal('attendance_penalty', 10, 2)->nullable();
            $table->decimal('gross_salary', 10, 2);
            $table->decimal('net_salary', 10, 2);
            $table->decimal('final_salary', 10, 2);
            $table->enum('status', ['paid', 'process']);
            $table->enum('paid_types', ['cash', 'bank'])->nullable();
            $table->date('pay_date')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');
            $table->foreignId('deleted_by')->nullable()->constrained('users');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('salaries');
    }
};
