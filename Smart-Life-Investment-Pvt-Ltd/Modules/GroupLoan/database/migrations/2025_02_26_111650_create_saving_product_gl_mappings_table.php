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
        Schema::create('saving_product_gl_mappings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('saving_products');
            $table->foreignId('entry_posting_id')->constrained('finance_entry_posting_categories');
            $table->foreignId('gl_category_id')->nullable()->constrained('finance_categories');
            $table->foreignId('gl_id')->nullable()->constrained('finance_charts_of_accounts');
            $table->boolean('is_npl')->default(false);
            $table->tinyInteger('status')->default(0);
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');
            $table->foreignId('deleted_by')->nullable()->constrained('users');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('saving_product_gl_mappings');
    }
};
