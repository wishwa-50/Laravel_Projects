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
        Schema::create('leasing_yard_devices_check_lists', function (Blueprint $table) {
            $table->id();
            $table->boolean('horn')->default(0);
            $table->string('horn_remark')->nullable();
            $table->boolean('radio_gasset')->default(0);
            $table->string('radio_gasset_remark')->nullable();
            $table->boolean('cd_player')->default(0);
            $table->string('cd_player_remark')->nullable();
            $table->boolean('cd_changer')->default(0);
            $table->string('cd_changer_remark')->nullable();
            $table->boolean('tv')->default(0);
            $table->string('tv_remark')->nullable();
            $table->boolean('sub_woofer')->default(0);
            $table->string('sub_woofer_remark')->nullable();
            $table->boolean('rivers_camera')->default(0);
            $table->string('rivers_camera_remark')->nullable();
            $table->boolean('power_antenna')->default(0);
            $table->string('power_antenna_remark')->nullable();
            $table->boolean('speakers')->default(0);
            $table->string('speakers_remark')->nullable();
            $table->boolean('ac_unit')->default(0);
            $table->string('ac_unit_remark')->nullable();
            $table->boolean('cigarette_lighter')->default(0);
            $table->string('cigarette_lighter_remark')->nullable();
            $table->boolean('battery')->default(0);
            $table->string('battery_remark')->nullable();
            $table->boolean('clock')->default(0);
            $table->string('clock_remark')->nullable();
            $table->boolean('cool_boxes')->default(0);
            $table->string('cool_boxes_remark')->nullable();
            $table->boolean('alternator')->default(0);
            $table->string('alternator_remark')->nullable();
            $table->boolean('starter_motor')->default(0);
            $table->string('starter_motor_remark')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leasing_yard_devices_check_lists');
    }
};
