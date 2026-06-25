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
            $table->unsignedBigInteger('branch_id');
            $table->foreign('branch_id')->references('id')->on('branches');
            $table->unsignedBigInteger('province_id');
            $table->foreign('province_id')->references('id')->on('provinces');
            $table->unsignedBigInteger('district_id');
            $table->foreign('district_id')->references('id')->on('districts');
            $table->unsignedBigInteger('city_id');
            $table->foreign('city_id')->references('id')->on('cities');
            $table->string('city')->nullable();
            $table->string('postal_code')->nullable();
            $table->string('g_s_division_name')->nullable();
            $table->string('code')->unique();
            $table->string('nic')->unique();
            $table->string('title');
            $table->longText('full_name');
            $table->string('name_with_initial');
            $table->enum('gender',['male','female','other']);
            $table->date('dob');
            $table->string('religion');
            $table->string('nationality');
            $table->longText('permanent_address')->nullable();
            $table->longText('residential')->nullable();
            $table->enum('marital_status',['single','married','unmarried','widowed','divorced','separated']);
            $table->string('mobile_no')->nullable();
            $table->string('land_line')->nullable();
            $table->text('image')->nullable();
            $table->enum('status',['pending','active','blacklist'])->default('pending');
            $table->float('joining_fee')->nullable();
            $table->date('joining_date')->nullable();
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
        Schema::dropIfExists('customers');
    }
};
