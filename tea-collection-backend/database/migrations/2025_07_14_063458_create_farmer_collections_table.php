<?php

use App\Models\Api\V1\FarmerLocation;
use App\Models\Api\V1\VehicleSession;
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
        Schema::create('farmer_collections', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(FarmerLocation::class)->constrained();
            $table->foreignIdFor(VehicleSession::class)->constrained();
            $table->string('number')->nullable();
            $table->integer('total_bags')->default(0);
            $table->float('total_weight', 14, 2)->default(0.00);
            $table->float('total_wet_weight', 14, 2)->default(0.00);
            $table->float('bag_weight', 14, 2)->default(0.00);
            $table->integer('total_wet_bags')->default(0);
            $table->timestamp('date_time');
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('farmer_collections');
    }
};
