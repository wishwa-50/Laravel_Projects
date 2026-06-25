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
        Schema::create('facility_has_other_charges', function (Blueprint $table) {
            $table->id();
            $table->string('charges_type');
            $table->unsignedBigInteger('facility_id');
            $table->foreign('facility_id')->references('id')->on('leasing_facility_details');
            $table->float('amount',11,2);
            $table->enum('charges_status',['pending','paid']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('facility_has_other_charges');
    }
};
