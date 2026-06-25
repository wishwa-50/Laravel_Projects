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
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('full_name');
            $table->string('name_with_initials');
            $table->string('nic')->unique();
            $table->string('passport')->unique()->nullable();
            $table->string('mobile_no')->unique();
            $table->string('landline')->unique();
            $table->string('email')->unique();
            $table->string('permanent_address');
            $table->string('residential_address');
            $table->unsignedBigInteger('province_id');
                $table->foreign('province_id')
                      ->references('id')
                      ->on('provinces');
            $table->unsignedBigInteger('district_id');
                $table->foreign('district_id')
                      ->references('id')
                      ->on('districts');
            $table->unsignedBigInteger('gnd');
                $table->foreign('gnd')
                      ->references('id')
                      ->on('gn_divisions');
            $table->unsignedBigInteger('branch_id');
                $table->foreign('branch_id')
                      ->references('id')
                      ->on('branches');
            $table->string('remark')->nullable();
              $table->longText('customer_photo')->nullable();
            $table->longText('nic_front_photo');
            $table->longText('nic_back_photo');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
