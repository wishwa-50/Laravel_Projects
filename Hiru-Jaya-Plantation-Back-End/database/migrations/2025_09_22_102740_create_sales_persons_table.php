<?php

use App\Enums\Titles;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Enums\UserStatus;


return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('sales_persons', function (Blueprint $table) {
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
            $table->unsignedBigInteger('branch_id');
                $table->foreign('branch_id')
                      ->references('id')
                      ->on('branches');
            $table->unsignedBigInteger('reporting_sales_person_hierarchy_id')->nullable();
            $table->string('commision_method');
            $table->integer('commision_rate')->nullable();
            $table->integer('commision_price')->nullable();
            $table->string('Remark')->nullable();
            $table->longText('sales_person_photo')->nullable();
            $table->longText('nic_front_photo');
            $table->longText('nic_back_photo');
            $table->string('status')->default(UserStatus::PENDING->value)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales_persons');
    }
};
