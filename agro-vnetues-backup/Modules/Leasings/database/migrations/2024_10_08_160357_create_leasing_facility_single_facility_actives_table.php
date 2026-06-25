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
        Schema::create('leasing_facility_single_facility_actives', function (Blueprint $table) {
           $table->id();
           $table->foreign('facility_id')->references('id')->on('leasing_facility_details');
           $table->unsignedBigInteger('facility_id')->nullable();
           $table->enum('payment_type', ['cash', 'banked', 'fund_transfer']);
           $table->string('reference');
           $table->foreign('bank_id')->references('id')->on('banks');
           $table->unsignedBigInteger('bank_id')->nullable();
           $table->foreign('detail_id')->references('id')->on('bank_accounts');
           $table->unsignedBigInteger('active_by')->nullable();
           $table->foreign('active_by')->references('id')->on('users');
           $table->timestamps();
           $table->unsignedBigInteger('detail_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leasing_facility_single_facility_actives');
    }
};
