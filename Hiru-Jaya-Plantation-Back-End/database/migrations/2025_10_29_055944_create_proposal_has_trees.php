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
        Schema::create('proposal_has_trees', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('plant_id')->unique();
                $table->foreign('plant_id')->references('id')->on('plants')->onDelete('cascade');

            $table->unsignedBigInteger('proposal_id');
                $table->foreign('proposal_id')->references('id')->on('proposals')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('proposal_has_trees');
    }
};
