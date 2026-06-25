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
        Schema::create('business_loan_facility_has_guarantors', function (Blueprint $table) {
            $table->id();
            $table->string('facility_code');
            $table->string('customer_code');
            $table->unsignedBigInteger('customer_id');
            $table->foreign('customer_id')->references('id')->on('customers');
            $table->string('gurantor');
            $table->unsignedBigInteger('branch_id');
            $table->foreign('branch_id')->references('id')->on('branches');
            $table->string('nic');
            $table->unsignedBigInteger('title_id');
            $table->foreign('title_id')->references('id')->on('titles');
            $table->string('full_name');
            $table->string('name_with_initial')->nullable();
            $table->string('marital_status');
            $table->string('gender');
            $table->unsignedBigInteger('relationship_id');
            $table->foreign('relationship_id')->references('id')->on('relationships');
            $table->date('dob');
            $table->string('mobile_no');
            $table->string('landline_no')->nullable();
            $table->unsignedBigInteger('province_id');
            $table->foreign('province_id')->references('id')->on('provinces');
            $table->unsignedBigInteger('district_id');
            $table->foreign('district_id')->references('id')->on('districts');
            $table->unsignedBigInteger('city_id');
            $table->foreign('city_id')->references('id')->on('cities');
            $table->unsignedBigInteger('occupation_id');
            $table->foreign('occupation_id')->references('id')->on('occupations');
            $table->text('permanent_address');
            $table->text('additional_address')->nullable();
            $table->string('office_business_name')->nullable();
            $table->string('office_contact_no')->nullable();
            $table->text('office_business_address')->nullable();
            $table->decimal('basic_income', 15, 2)->nullable();
            $table->decimal('other_income', 15, 2)->nullable();
            $table->decimal('expenses', 15, 2)->nullable();
            $table->decimal('net_income', 15, 2)->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->foreign('created_by')->references('id')->on('users');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('updated_by')->references('id')->on('users');
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->foreign('deleted_by')->references('id')->on('users');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('business_loan_facility_has_guarantors');
    }
};
