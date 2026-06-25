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
        Schema::create('plants', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('plant_code')->unique();
            $table->unsignedBigInteger('plant_type_id');
                $table->foreign('plant_type_id')->references('id')->on('plant_types')->onDelete('cascade');

            $table->unsignedBigInteger('plant_state_id');
                $table->foreign('plant_state_id')->references('id')->on('plant_states')->onDelete('cascade');

            $table->string('remark')->nullable();
            $table->boolean('owned')->default(false);
            // $table->integer('quantity')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plants');
    }
};
