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
        Schema::create('valuation_companies', function (Blueprint $table) {
            $table->id();
            $table->string('company_name')->nullable();

            $table->string('contact_person_1_name')->nullable();
            $table->string('contact_person_2_name')->nullable();

            $table->string('contact_person_1_mobile', 20)->nullable();
            $table->string('contact_person_2_mobile', 20)->nullable();

            $table->text('address')->nullable();
            $table->text('note')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('valuation_companies');
    }
};
