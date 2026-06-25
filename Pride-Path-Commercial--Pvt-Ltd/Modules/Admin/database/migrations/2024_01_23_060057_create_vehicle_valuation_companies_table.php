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
        Schema::create('vehicle_valuation_companies', function (Blueprint $table) {
            $table->id();
            $table->string('br_no')->unique();
            $table->string('company_name');
            $table->string('contact_person',100);
            $table->string('address',255);
            $table->string('mobile_no',15);
            $table->string('landline_no',15);
            $table->string('remark',500);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicle_valuation_companies');
    }
};
