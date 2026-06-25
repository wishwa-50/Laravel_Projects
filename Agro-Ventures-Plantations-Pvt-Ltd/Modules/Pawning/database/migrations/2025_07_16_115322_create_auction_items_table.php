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
        Schema::create('auction_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('auction_id');
            $table->foreign('auction_id')->references('id')->on('auctions');
            $table->unsignedBigInteger('loan_id');
            $table->foreign('loan_id')->references('id')->on('pawning_loans');
            $table->unsignedBigInteger('article_id');
            $table->foreign('article_id')->references('id')->on('loan_has_articles');
            $table->decimal('start_price', 10, 2)->nullable();
            $table->decimal('sold_price', 10, 2)->nullable();
            $table->unsignedBigInteger('sold_to_user_id')->nullable();
            $table->foreign('sold_to_user_id')->references('id')->on('users');
            $table->enum('status', ['pending', 'sold' ,'unsold'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('auction_items');
    }
};
