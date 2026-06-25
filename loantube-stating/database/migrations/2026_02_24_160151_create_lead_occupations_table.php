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
        Schema::create('lead_occupations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->constrained('customer_leads')->onDelete('cascade');
            $table->string('type')->nullable();
            $table->string('designation')->nullable();
            $table->string('br_no')->nullable();
            $table->string('business_address_01')->nullable();
            $table->string('business_address_02')->nullable();
            $table->string('business_address_03')->nullable();
            $table->string('contact_no')->nullable();
            $table->string('email')->nullable();
            $table->string('longitude')->nullable();
            $table->string('business_started_year')->nullable();
            $table->boolean('owns_bank_account')->default(false);
            $table->decimal('monthly_salary_income', 15, 2)->nullable();
            $table->string('from_date')->nullable();
            $table->string('to_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lead_occupations');
    }
};
