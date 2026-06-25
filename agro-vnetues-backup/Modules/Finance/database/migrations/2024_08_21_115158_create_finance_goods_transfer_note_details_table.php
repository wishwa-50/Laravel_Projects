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
        Schema::create('finance_goods_transfer_note_details', function (Blueprint $table) {
            $table->unsignedBigInteger('gtn_id');
            $table->unsignedBigInteger('item_id');
            $table->integer('available_qty')->nullable();
            $table->integer('qty');
            $table->decimal('amount',15,2);
            $table->string('serial_no',20)->nullable();
            $table->foreign('gtn_id')->references('id')->on('finance_goods_transfer_note_header');
            $table->foreign('item_id')->references('id')->on('finance_products');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('finance_goods_transfer_note_details');
    }
};
