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
        Schema::create('finance_fixed_asset_sub', function (Blueprint $table) {
            $table->id();
            $table->string('name',150)->unique();
            $table->unsignedBigInteger('main_category');
            $table->integer('created_by')->unsigned();
            $table->dateTime('created_date');
            $table->integer('deleted_by')->nullable(true);
            $table->softDeletes();
            $table->timestamps();
            $table->foreign('main_category')->references('id')->on('finance_fixed_asset_main');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('finance_fixed_asset_sub');
    }
};
