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
        Schema::create('leasing_yard_tractor_details_check_lists', function (Blueprint $table) {
            $table->id();
            $table->boolean('tractor_rotary')->default(0);
            $table->string('tractor_rotary_remark')->nullable();
            $table->boolean('tractor_mud_wheel')->default(0);
            $table->string('tractor_mud_wheel_remark')->nullable();
            $table->boolean('tractor_rear_wheel')->default(0);
            $table->string('tractor_rear_wheel_remark')->nullable();
            $table->boolean('tractor_rear_seat')->default(0);
            $table->string('tractor_rear_seat_remark')->nullable();
            $table->boolean('tractor_bonnet')->default(0);
            $table->string('tractor_bonnet_remark')->nullable();
            $table->boolean('tractor_belt')->default(0);
            $table->string('tractor_belt_remark')->nullable();
            $table->boolean('tractor_belt_guard')->default(0);
            $table->string('tractor_belt_guard_remark')->nullable();
            $table->boolean('tractor_accelerator_adjustment')->default(0);
            $table->string('tractor_accelerator_adjustment_remark')->nullable();
            $table->boolean('tractor_gear_oil_cap')->default(0);
            $table->string('tractor_gear_oil_cap_remark')->nullable();
            $table->boolean('tractor_gear_ball')->default(0);
            $table->string('tractor_gear_ball_remark')->nullable();
            $table->boolean('tractor_mud_wheel_cover')->default(0);
            $table->string('tractor_mud_wheel_cover_remark')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leasing_yard_tractor_details_check_lists');
    }
};
