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
        Schema::create('approve_check_lists', function (Blueprint $table) {
            $table->id();
            $table->string('description', 45)->nullable();
            $table->unsignedBigInteger('approval_level_id');
            $table->softDeletes();
            $table->timestamps();

            // Foreign key constraint
            $table->foreign('approval_level_id')->references('id')->on('approval_levels');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('approve_check_lists');
    }
};
