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
        Schema::table('customer_loans', function (Blueprint $table) {
            $table->unsignedBigInteger('product_item_id')->nullable()->after('product_id');
            $table->date('first_collection_date')->nullable()->after('collection_date_type');
            $table->string('collection_day', 20)->nullable()->after('first_collection_date');

            // Foreign Key
            $table->foreign('product_item_id')->references('id')->on('product_has_items');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('customer_loans', function (Blueprint $table) {
            $table->dropForeign(['product_item_id']);
            $table->dropColumn(['product_item_id', 'first_collection_date', 'collection_day']);
        });
    }
};
