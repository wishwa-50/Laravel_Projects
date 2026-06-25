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
        Schema::create('leasing_vehicle', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('leasing_vehicle_id')->nullable();
            $table->unsignedBigInteger('customer_leasing_loan_id')->nullable();
            $table->unsignedBigInteger('vehicle_type_id')->nullable();
            $table->unsignedBigInteger('vehicle_make_id')->nullable();
            $table->unsignedBigInteger('vehicle_model_id')->nullable();
            
            $table->string('vehicle_status')->nullable();
            $table->string('engine_cc')->nullable();
            $table->string('chasis_no')->nullable();
            $table->dateTime('manufacturing_year')->nullable();
            $table->unsignedBigInteger('color_id')->nullable();
            $table->string('usage')->nullable();
            $table->string('country_of_origin')->nullable();
            $table->string('type_of_body')->nullable();
            $table->string('equipment')->nullable();
            $table->dateTime('registered_year')->nullable();
            $table->string('registered_no')->nullable();
            
            $table->unsignedBigInteger('valutaion_company_id')->nullable();
            $table->unsignedBigInteger('insuarancee_company_id')->nullable(); // Matches diagram spelling
            
            $table->decimal('insurance_amount', 15, 2)->nullable();
            $table->decimal('insurance_premium', 15, 2)->nullable();
            $table->dateTime('insuarance_start_date')->nullable();
            $table->dateTime('insuarance_expiry_date')->nullable();
            
            $table->unsignedBigInteger('supplier_id')->nullable();
            $table->decimal('supplier_rno', 15, 2)->nullable(); // Matches diagram DECIMAL(fk)

            $table->timestamps();
            $table->softDeletes();

            // Foreign Keys
            $table->foreign('customer_leasing_loan_id')->references('id')->on('customer_leasing_loan')->onDelete('cascade');
            $table->foreign('vehicle_type_id')->references('id')->on('vehicle_types')->onDelete('set null');
            $table->foreign('vehicle_model_id')->references('id')->on('vehicle_models')->onDelete('set null');
            $table->foreign('valutaion_company_id')->references('id')->on('valuation_companies')->onDelete('set null');
            $table->foreign('insuarancee_company_id')->references('id')->on('insuarance_companies')->onDelete('set null');
            $table->foreign('supplier_id')->references('id')->on('suppliers')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leasing_vehicle');
    }
};
