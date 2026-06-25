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
        Schema::create('sales_person_has_hierarchy', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('sales_person_id')->unique();
                $table->foreign('sales_person_id')
                      ->references('id')
                      ->on('sales_persons')
                      ->onDelete('cascade');
            $table->unsignedBigInteger('heirarchy_id');
                $table->foreign('heirarchy_id')
                      ->references('id')
                      ->on('hierarchical_positions');
            $table->unsignedBigInteger('branch_id');
                $table->foreign('branch_id')
                      ->references('id')
                      ->on('branches');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales_person_has_hierarchy');
    }
};
