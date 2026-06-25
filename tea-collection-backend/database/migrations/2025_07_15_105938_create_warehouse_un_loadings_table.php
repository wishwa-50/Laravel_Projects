<?php

use App\Models\Api\V1\VehicleSession;
use App\Models\Api\V1\Warehouse;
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
        Schema::create('warehouse_un_loadings', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Warehouse::class)->constrained();
            $table->foreignIdFor(VehicleSession::class)->constrained();
            $table->timestamp('unloaded_at')->nullable();
            $table->integer('bags_count')->default(0);
            $table->float('bags_weight', 14, 2)->default(0.00);
            $table->float('total_weight', 14, 2)->default(0.00);
            $table->float('total_wet_weight', 14, 2)->default(0.00);
            $table->float('matured_leaf_weight', 14, 2)->default(0.00);
            $table->float('net_weight', 14, 2)->default(0.00);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('warehouse_un_loadings');
    }
};
