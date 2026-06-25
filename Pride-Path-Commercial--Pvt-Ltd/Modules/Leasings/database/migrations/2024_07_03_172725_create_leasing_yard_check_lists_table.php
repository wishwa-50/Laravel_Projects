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
        Schema::create('leasing_yard_check_lists', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('yard_lights_check_list_id');
            $table->foreign('yard_lights_check_list_id')->references('id')->on('leasing_yard_lights_check_lists');
            $table->unsignedBigInteger('yard_devices_check_list_id');
            $table->foreign('yard_devices_check_list_id')->references('id')->on('leasing_yard_devices_check_lists');
            $table->unsignedBigInteger('yard_wheels_check_list_id');
            $table->foreign('yard_wheels_check_list_id')->references('id')->on('leasing_yard_wheels_check_lists');
            $table->unsignedBigInteger('yard_tools_check_list_id');
            $table->foreign('yard_tools_check_list_id')->references('id')->on('leasing_yard_tools_check_lists');
            $table->unsignedBigInteger('yard_fittings_check_list_id');
            $table->foreign('yard_fittings_check_list_id')->references('id')->on('leasing_yard_fittings_check_lists');
            $table->unsignedBigInteger('yard_tractor_check_list_id');
            $table->foreign('yard_tractor_check_list_id')->references('id')->on('leasing_yard_tractor_details_check_lists');
            $table->text('others_note')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leasing_yard_check_lists');
    }
};
