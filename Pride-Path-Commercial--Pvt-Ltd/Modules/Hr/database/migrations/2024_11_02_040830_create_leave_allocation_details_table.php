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
        Schema::create('leave_allocation_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('leave_allocation_id');
            $table->unsignedBigInteger('leave_type_id');
            $table->integer('leave_counts');
            $table->foreign('leave_allocation_id')->references('id')->on('leave_allocations');
            $table->foreign('leave_type_id')->references('id')->on('leave_types');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leave_allocation_details');
    }
};
