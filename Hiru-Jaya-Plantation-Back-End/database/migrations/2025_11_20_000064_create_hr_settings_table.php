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
        Schema::create('hr_settings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id');
            $table->string('site_logo')->nullable();
            $table->string('site_title')->nullable();
            $table->string('site_description')->nullable();
            $table->string('copyright')->nullable();
            $table->string('contact_no')->nullable();
            $table->string('currency')->nullable();
            $table->string('currency_symbol')->nullable();
            $table->string('address')->nullable();
            $table->integer('day_working_hours')->nullable();
            $table->integer('continous_working_hours')->nullable();
            $table->decimal('monthly_working_days',4,1)->nullable();
            $table->decimal('month_working_hours',4,1)->nullable();
            $table->decimal('day_inactive_hours',3,1)->nullable();
            $table->decimal('overtime_lower_limit',2,1)->nullable();
            $table->decimal('late_lower_limit',2,1)->nullable();
            $table->decimal('overtime_rate',2,1)->nullable();
            $table->decimal('holiday_rate',2,1)->nullable();
            $table->decimal('offday_rate',2,1)->nullable();
            $table->string('month_end_schedule_date',2)->nullable();
            $table->integer('salary_cal_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hr_settings');
    }
};
