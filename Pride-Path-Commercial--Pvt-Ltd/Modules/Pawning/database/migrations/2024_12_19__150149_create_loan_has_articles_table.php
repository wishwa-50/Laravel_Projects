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
        Schema::create('loan_has_articles', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('loan_id');
            $table->unsignedBigInteger('category_id');
            $table->unsignedBigInteger('sub_category_id');
            $table->double('gross_Weight', 10, 2);
            $table->double('net_Weight', 10, 2);
            $table->unsignedBigInteger('actual_ct_id');
            $table->unsignedBigInteger('densimeter_ct_id');
            $table->double('max_value', 10, 2);
            $table->dateTime('created_date');
            $table->integer('created_user_id');
            $table->integer('article_status')->default(0);
            $table->longText('remark');
            $table->timestamps();

            $table->foreign('loan_id')->references('id')->on('pawning_loans');
            $table->foreign('category_id')->references('id')->on('pawning_categories');
            $table->foreign('actual_ct_id')->references('id')->on('pawning_k_ts');
            $table->foreign('densimeter_ct_id')->references('id')->on('pawning_k_ts');
            $table->foreign('sub_category_id')->references('id')->on('pawning_sub_categories');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loan_has_articles');
    }
};
