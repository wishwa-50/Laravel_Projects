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
        Schema::create('leasing_vehicle_has_document_images', function (Blueprint $table) {
            $table->id('leasing_vehicle_has_document_id');
            $table->unsignedBigInteger('leasing_vehicle_id');
            $table->string('image_type')->nullable();
            $table->string('image_url')->nullable();
            $table->timestamps();

            $table->foreign('leasing_vehicle_id')
                  ->references('id')
                  ->on('leasing_vehicle')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leasing_vehicle_has_document_images');
    }
};
