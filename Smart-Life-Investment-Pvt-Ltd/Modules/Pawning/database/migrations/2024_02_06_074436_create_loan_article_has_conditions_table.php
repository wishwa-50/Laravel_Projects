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
        Schema::create('loan_article_has_conditions', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('loan_id');
            $table->foreign('loan_id')->references('id')->on('pawning_loans');

            $table->unsignedBigInteger('article_id');
            $table->foreign('article_id')->references('id')->on('loan_has_articles');

            $table->unsignedBigInteger('condition_id');
            $table->foreign('condition_id')->references('id')->on('article_conditions');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loan_article_has_conditions');
    }
};
