<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('group_loan_facility_has_charges', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('facility_id');
            $table->foreign('facility_id')->references('id')->on('group_loan_facility_details');
            $table->unsignedBigInteger('charge_id');
            $table->foreign('charge_id')->references('id')->on('loan_charges_types');
            $table->double('value');
            $table->enum('value_type', ['rate', 'amount']);
            $table->enum('status', ['paid', 'pending'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('group_loan_facility_has_charges');
    }
};
