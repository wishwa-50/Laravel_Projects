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
        Schema::create('leasing_insurance_premia', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('facility_id')->nullable();
            $table->foreign('facility_id')->references('id')->on('leasing_facility_details');
            $table->unsignedBigInteger('vehicle_detail_id')->nullable();
            $table->foreign('vehicle_detail_id')->references('id')->on('leasing_vehicle_details');
            $table->unsignedBigInteger('insurance_company_id');
            $table->foreign('insurance_company_id')->references('id')->on('insurance_companies');
            $table->float('insurance_amount', 12, 2);
            $table->float('insurance_premium', 12, 2);
            $table->date('starting_date');
            $table->date('expiry_date');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leasing_insurance_premia');
    }
};
