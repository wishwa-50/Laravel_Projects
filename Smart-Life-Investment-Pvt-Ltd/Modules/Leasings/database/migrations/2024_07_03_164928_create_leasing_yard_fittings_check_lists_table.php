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
        Schema::create('leasing_yard_fittings_check_lists', function (Blueprint $table) {
            $table->id();
            $table->boolean('wiper_motor')->default(0);
            $table->string('wiper_motor_remark')->nullable();
            $table->boolean('front_wiper')->default(0);
            $table->string('front_wiper_remark')->nullable();
            $table->boolean('rear_wiper')->default(0);
            $table->string('rear_wiper_remark')->nullable();
            $table->boolean('wiper_washer_nozzle')->default(0);
            $table->string('wiper_washer_nozzle_remark')->nullable();
            $table->boolean('number_plates')->default(0);
            $table->string('number_plates_remark')->nullable();
            $table->boolean('sun_visor')->default(0);
            $table->string('sun_visor_remark')->nullable();
            $table->boolean('fuel_caps')->default(0);
            $table->string('fuel_caps_remark')->nullable();
            $table->boolean('brake_oil_cap')->default(0);
            $table->string('brake_oil_cap_remark')->nullable();
            $table->boolean('gear_knob')->default(0);
            $table->string('gear_knob_remark')->nullable();
            $table->boolean('radiator_cap')->default(0);
            $table->string('radiator_cap_remark')->nullable();
            $table->boolean('oil_cap')->default(0);
            $table->string('oil_cap_remark')->nullable();
            $table->boolean('ashtray')->default(0);
            $table->string('ashtray_remark')->nullable();
            $table->boolean('hub_caps')->default(0);
            $table->string('hub_caps_remark')->nullable();
            $table->boolean('fire_extinguishers')->default(0);
            $table->string('fire_extinguishers_remark')->nullable();
            $table->boolean('side_mirror')->default(0);
            $table->string('side_mirror_remark')->nullable();
            $table->boolean('aerial')->default(0);
            $table->string('aerial_remark')->nullable();
            $table->boolean('door_handles')->default(0);
            $table->string('door_handles_remark')->nullable();
            $table->boolean('door_visor_right')->default(0);
            $table->string('door_visor_right_remark')->nullable();
            $table->boolean('door_visor_left')->default(0);
            $table->string('door_visor_left_remark')->nullable();
            $table->boolean('mud_covers')->default(0);
            $table->string('mud_covers_remark')->nullable();
            $table->boolean('tire_spoilers')->default(0);
            $table->string('tire_spoilers_remark')->nullable();
            $table->boolean('roller_bar')->default(0);
            $table->string('roller_bar_remark')->nullable();
            $table->boolean('hood_light_wiper')->default(0);
            $table->string('hood_light_wiper_remark')->nullable();
            $table->boolean('front_buffer')->default(0);
            $table->string('front_buffer_remark')->nullable();
            $table->boolean('rear_buffer')->default(0);
            $table->string('rear_buffer_remark')->nullable();
            $table->boolean('room_mirror')->default(0);
            $table->string('room_mirror_remark')->nullable();
            $table->boolean('seats')->default(0);
            $table->string('seats_remark')->nullable();
            $table->boolean('headrests')->default(0);
            $table->string('headrests_remark')->nullable();
            $table->boolean('carpets')->default(0);
            $table->string('carpets_remark')->nullable();
            $table->boolean('hood_racks')->default(0);
            $table->string('hood_racks_remark')->nullable();
            $table->boolean('ladders')->default(0);
            $table->string('ladders_remark')->nullable();
            $table->boolean('safe_belts')->default(0);
            $table->string('safe_belts_remark')->nullable();
            $table->boolean('door_locks')->default(0);
            $table->string('door_locks_remark')->nullable();
            $table->boolean('windscreen_front')->default(0);
            $table->string('windscreen_front_remark')->nullable();
            $table->boolean('windscreen_back')->default(0);
            $table->string('windscreen_back_remark')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leasing_yard_fittings_check_lists');
    }
};
