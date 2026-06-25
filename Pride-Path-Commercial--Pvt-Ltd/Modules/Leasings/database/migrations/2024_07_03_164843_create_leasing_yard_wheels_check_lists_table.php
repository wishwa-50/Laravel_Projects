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
        Schema::create('leasing_yard_wheels_check_lists', function (Blueprint $table) {
            $table->id();
            $table->boolean('front_leftside_wheel')->default(0);
            $table->string('front_leftside_wheel_remark')->nullable();
            $table->boolean('front_rightside_wheel')->default(0);
            $table->string('front_rightside_wheel_remark')->nullable();
            $table->boolean('rear_leftside_wheel')->default(0);
            $table->string('rear_leftside_wheel_remark')->nullable();
            $table->boolean('rear_rightside_wheel')->default(0);
            $table->string('rear_rightside_wheel_remark')->nullable();
            $table->boolean('spear_wheel')->default(0);
            $table->string('spear_wheel_remark')->nullable();
            $table->boolean('alloy_wheels_and_caps')->default(0);
            $table->string('alloy_wheels_and_caps_remark')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leasing_yard_wheels_check_lists');
    }
};
