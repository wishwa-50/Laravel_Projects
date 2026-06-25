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
        Schema::create('plant_states', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('address');
            $table->unsignedBigInteger("province_id");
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

            $table->integer('expected_trees')->default(0);

            $table->decimal('latitude',10,8)->nullable();
            $table->decimal('longitude',11,8)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plant_states');
    }
};
