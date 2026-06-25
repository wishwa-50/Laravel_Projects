<?php

use App\Enums\VehicleSessionStatus;
use App\Enums\VehicleSessionType;
use App\Models\Api\V1\Vehicle;
use App\Models\User;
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
        Schema::create('vehicle_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(User::class)->constrained();
            $table->foreignIdFor(Vehicle::class)->constrained();
            $table->string('type',20)->default(VehicleSessionType::FARMER_LOADING); // Assuming 'farmer loading' is the default type
            $table->string('reason')->nullable();
            $table->timestamp('start_at')->nullable();
            $table->float('start_mileage',14,2)->nullable();
            $table->timestamp('end_at')->nullable();
            $table->float('end_mileage',14,2)->nullable();
            $table->string('status', 10)->default(VehicleSessionStatus::ACTIVE);// Assuming 'active'
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicle_sessions');
    }
};
