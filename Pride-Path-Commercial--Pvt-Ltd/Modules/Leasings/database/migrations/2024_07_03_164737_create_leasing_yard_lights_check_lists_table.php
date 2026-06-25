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
        Schema::create('leasing_yard_lights_check_lists', function (Blueprint $table) {
            $table->id();
            $table->boolean('hood_lamp')->default(0);
            $table->string('hood_lamp_remark')->nullable();
            $table->boolean('side_lamps')->default(0);
            $table->string('side_lamps_remark')->nullable();
            $table->boolean('indicator_lamps')->default(0);
            $table->string('indicator_lamps_remark')->nullable();
            $table->boolean('tail_lamp')->default(0);
            $table->string('tail_lamp_remark')->nullable();
            $table->boolean('parking_signals')->default(0);
            $table->string('parking_signals_remark')->nullable();
            $table->boolean('number_plate_light')->default(0);
            $table->string('number_plate_light_remark')->nullable();
            $table->boolean('dashboard_lights')->default(0);
            $table->string('dashboard_lights_remark')->nullable();
            $table->boolean('fog_lamps')->default(0);
            $table->string('fog_lamps_remark')->nullable();
            $table->boolean('head_lamps')->default(0);
            $table->string('head_lamps_remark')->nullable();
            $table->boolean('extra_brake_lights')->default(0);
            $table->string('extra_brake_lights_remark')->nullable();
            $table->boolean('other_lamps')->default(0);
            $table->string('other_lamps_remark')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leasing_yard_lights_check_lists');
    }
};
