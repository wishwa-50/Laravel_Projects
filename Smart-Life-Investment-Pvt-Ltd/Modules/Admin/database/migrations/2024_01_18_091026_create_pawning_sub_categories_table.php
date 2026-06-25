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
        Schema::create('pawning_sub_categories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pawning_category_id');
            $table->string('code')->unique();
            $table->string('name');
            $table->softDeletes();
            $table->timestamps();
            $table->foreign('pawning_category_id')->references('id')->on('pawning_categories');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pawning_sub_categories');
    }
};
