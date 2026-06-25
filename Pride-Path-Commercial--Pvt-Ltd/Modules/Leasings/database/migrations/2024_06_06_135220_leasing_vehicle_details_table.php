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
        Schema::create('leasing_vehicle_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('facility_code_id')->nullable();
            $table->foreign('facility_code_id')->references('id')->on('leasing_loan_codes');
            $table->unsignedBigInteger('customer_id');
            $table->foreign('customer_id')->references('id')->on('customers');
            $table->unsignedBigInteger('make_id');
            $table->foreign('make_id')->references('id')->on('vehicle_makes');
            $table->unsignedBigInteger('type_id');
            $table->foreign('type_id')->references('id')->on('vehicle_types');
            $table->unsignedBigInteger('model_id');
            $table->foreign('model_id')->references('id')->on('vehicle_models');
            $table->string('vehicle_status');
            $table->integer('engine_cc');
            $table->string('chassis_no');
            $table->year('manufacturing_year');
            $table->string('color');
            $table->string('usage');
            $table->string('country_of_origin');
            $table->string('body_type');
            $table->string('equipment');
            $table->year('registered_year');
            $table->string('registered_no');
            $table->unsignedBigInteger('valuation_company_id');
            $table->foreign('valuation_company_id')->references('id')->on('vehicle_valuation_companies');
            $table->unsignedBigInteger('insurance_company_id');
            $table->foreign('insurance_company_id')->references('id')->on('insurance_companies');
            $table->float('insurance_amount', 12, 2);
            $table->float('insurance_premium', 12, 2);
            $table->date('starting_date');
            $table->date('expiry_date');
            $table->unsignedBigInteger('supplier_id');
            $table->foreign('supplier_id')->references('id')->on('leasing_supplier_details');
//            $table->string('supplier_rno');
            $table->text('photo1');
            $table->text('photo2');
            $table->text('photo3');
            $table->text('photo5');
            $table->text('photo6');
            $table->text('photo4');
            $table->text('valuation_report');
            $table->text('cr_copy');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->foreign('created_by')->references('id')->on('users');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('updated_by')->references('id')->on('users');
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->foreign('deleted_by')->references('id')->on('users');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leasing_vehicle_details');
    }
};
