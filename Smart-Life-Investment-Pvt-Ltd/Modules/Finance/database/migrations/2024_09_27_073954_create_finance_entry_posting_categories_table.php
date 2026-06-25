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
        Schema::create('finance_entry_posting_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('main_category_id')->nullable();
            $table->foreignId('sub_category_id')->nullable();
            $table->foreignId('category_id')->nullable();
            $table->tinyInteger('is_npl');
            $table->tinyInteger('is_saving')->default(0);
            $table->string('use_products')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('finance_entry_posting_categories');
    }
};
