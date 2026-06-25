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
        Schema::create('employee_addresses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_id');
            $table->string('permenent_address_1');
            $table->string('permenent_address_2')->nullable();
            $table->string('permenent_address_3')->nullable();
            $table->unsignedBigInteger('permenent_city_id')->nullable();
            $table->unsignedBigInteger('permenent_country_id')->nullable();
            $table->string('residential_address_1')->nullable();
            $table->string('residential_address_2')->nullable();
            $table->string('residential_address_3')->nullable();
            $table->unsignedBigInteger('residential_city_id')->nullable();
            $table->unsignedBigInteger('residential_country_id')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('employee_id')->references('id')->on('employees');
            // $table->foreign('permenent_city_id')->references('id')->on('cities');
            // $table->foreign('residential_city_id')->references('id')->on('cities');
            // $table->foreign('created_by')->references('id')->on('users');
            // $table->foreign('updated_by')->references('id')->on('users');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_addresses');
    }
};
