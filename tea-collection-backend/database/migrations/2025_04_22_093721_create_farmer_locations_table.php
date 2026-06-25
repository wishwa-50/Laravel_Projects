<?php

use App\Models\Api\V1\Farmer;
use App\Models\Api\V1\Village;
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
        Schema::create('farmer_locations', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Farmer::class)->constrained();
            $table->foreignIdFor(Village::class)->constrained();
            $table->double('acre', 10, 2);
            $table->string('longitude', 15)->nullable();
            $table->string('latitude', 15)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('farmer_locations');
    }
};
