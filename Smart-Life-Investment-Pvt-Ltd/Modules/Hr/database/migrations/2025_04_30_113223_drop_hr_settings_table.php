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
        Schema::dropIfExists('hr_settings');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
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
            $table->integer('monthly_working_days')->nullable();
            $table->integer('monthly_working_hours')->nullable();
            $table->integer('day_working_inactive_hours')->nullable();
            $table->integer('overtime_lower_limit_hours')->nullable();
            $table->integer('overtime_rate')->nullable();
            $table->boolean('is_saturday_working')->default(true);
            $table->boolean('is_sunday_working')->default(false);
            $table->integer('saturday_working_hours')->nullable();
            $table->integer('sunday_working_hours')->nullable();
            $table->integer('holiday_rate')->nullable();
            $table->integer('weekend_rate')->nullable();
            $table->string('month_end_schedule_date')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
};
