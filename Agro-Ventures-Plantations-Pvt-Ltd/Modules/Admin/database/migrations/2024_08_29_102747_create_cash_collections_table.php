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
        Schema::create('cash_collections', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('cash_register_id');
            $table->foreign('cash_register_id')->references('id')->on('cash_registers');
            $table->double('micro_collections')->default(0.0);
            $table->double('bl_collections')->default(0.0);
            $table->double('pl_collections')->default(0.0);
            $table->double('hp_collections')->default(0.0);
            $table->double('pawning_collections')->default(0.0);
            $table->double('total_collection')->storedAs('micro_collections + bl_collections + pl_collections + hp_collections + pawning_collections');
            $table->double('total_cash_in_hand')->default(0.0)->comment('cashier_delimitations_total');
            $table->double('excess_cash')->default(0.0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cash_collections');
    }
};
