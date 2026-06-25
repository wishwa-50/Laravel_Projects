<?php

use App\Models\Api\V1\FarmerCollection;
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
        Schema::create('collection_details', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(FarmerCollection::class)->constrained();
            $table->float('weight', 14, 2)->default(0.00);
            $table->boolean('is_wet')->default(false);
            $table->float('wet_weight', 14, 2)->default(0.00);
            $table->integer('bags_count')->default(0);
            $table->float('bags_weight', 14, 2)->default(0.00);
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('collection_details');
    }
};
