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
        Schema::create('insuarance_companies', function (Blueprint $table) {
            $table->id();
            $table->string('company_code')->nullable();
            $table->string('company_name')->nullable();
            $table->text('head_office_address')->nullable();
            $table->string('contact_person')->nullable();
            $table->string('contact_mobile', 20)->nullable();
            $table->string('contact_email')->nullable();
            $table->string('contact_person2')->nullable();
            $table->string('contact_person2_mobile', 20)->nullable();
            $table->string('contact_person2_email')->nullable();
            $table->decimal('commision_rate', 5, 2)->nullable();
            $table->string('bank_account_no')->nullable();
            $table->string('bank_account_name')->nullable();
            $table->string('bank_name')->nullable();
            $table->boolean('status')->default(true);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('insuarance_companies');
    }
};
