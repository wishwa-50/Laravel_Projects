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
        Schema::create('approve_designations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('approval_level_id');
            $table->unsignedBigInteger('user_designation_id');
            $table->softDeletes();
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('approval_level_id')->references('id')->on('approval_levels');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    }
};
