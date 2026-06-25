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
        Schema::create('compulsory_saving_intrests', function (Blueprint $table) {
            $table->id();
            $table->double('rate');
            $table->unsignedBigInteger('main_product_id');
            $table->foreign('main_product_id')->references('id')->on('main_products');
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->unsignedBigInteger('created_user');
            $table->foreign('created_user')->references('id')->on('users');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('compulsory_saving_intrests');
    }
};
