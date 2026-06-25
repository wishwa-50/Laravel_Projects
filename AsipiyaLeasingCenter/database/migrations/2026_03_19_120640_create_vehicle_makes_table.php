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
        Schema::table('vehicle_makes', function (Blueprint $table) {
            // Rename or add the specific vehicle_make column
            $table->string('vehicle_make')->after('id');

            // Add relationship to a parent vehicle type if applicable
            $table->foreignId('vehicle_type_id')
                ->nullable()
                ->after('vehicle_make')
                ->constrained('vehicle_types')
                ->onDelete('cascade');

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicle_types');

    }
};
