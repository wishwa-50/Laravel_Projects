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
        Schema::create('leasing_yard_has_facilities', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('facility_id');
            $table->foreign('facility_id')->references('id')->on('leasing_facility_details');
            $table->unsignedBigInteger('yard_id');
            $table->foreign('yard_id')->references('id')->on('vehicle_yards');
            $table->unsignedBigInteger('check_list_id');
            $table->foreign('check_list_id')->references('id')->on('leasing_yard_check_lists');
            $table->enum('release_status', ['not_released', 'settled', 'transferred', 'auction', 'settle_pending', 'transfer_pending', 'auction_pending'])->default('not_released');
            $table->unsignedBigInteger('check_list_release_id')->nullable();
            $table->foreign('check_list_release_id')->references('id')->on('leasing_yard_check_lists');
            $table->unsignedBigInteger('auction_company_id')->nullable();
            $table->foreign('auction_company_id')->references('id')->on('auction_companies');
            $table->string('auction_address')->nullable();
            $table->string('auction_location')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leasing_yard_has_facilities');
    }
};