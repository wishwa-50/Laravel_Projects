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
        Schema::create('cashier_delimitations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('cash_collection_id');
            $table->foreign('cash_collection_id')->references('id')->on('cash_collections');
            $table->integer('count')->default(0);
            $table->enum('type',['note','coin']);
            $table->enum('value', ['5000','2000','1000','500','100','50','20','10','5','2','1','0.50']);
            $table->double('cash_blance')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cashier_delimitations');
    }
};
