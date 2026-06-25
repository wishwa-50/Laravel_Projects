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
        Schema::create('commission_rates', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('commission_type_id');
                $table->foreign('commission_type_id')->references('id')->on('commission_types');

            $table->unsignedBigInteger('hierarchy_id');
                $table->foreign('hierarchy_id')->references('id')->on('hierarchical_positions');

            $table->decimal('rate' , 5,2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commission_rates');
    }
};
