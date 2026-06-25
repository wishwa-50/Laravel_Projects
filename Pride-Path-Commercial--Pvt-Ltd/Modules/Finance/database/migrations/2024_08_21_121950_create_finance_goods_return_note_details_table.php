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
        Schema::create('finance_goods_return_note_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('grn_id');
            $table->unsignedBigInteger('item_id');
            $table->integer('qty');
            $table->decimal('amount', 15, 2);
            $table->string('serial_no', 20)->nullable(true);
            $table->foreign('grn_id')->references('id')->on('finance_goods_return_note_header');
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
        Schema::dropIfExists('finance_goods_return_note_details');
    }
};
