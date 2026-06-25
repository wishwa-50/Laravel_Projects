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
        Schema::create('finance_fixed_asset_main', function (Blueprint $table) {
            $table->id();
            $table->string('name',150);
            $table->unsignedBigInteger('disposal_controller');
            $table->unsignedBigInteger('disposal_income');
            $table->integer('created_by')->unsigned();
            $table->dateTime('created_date');
            $table->integer('deleted_by')->nullable(true);
            $table->softDeletes();
            $table->timestamps();
            $table->foreign('disposal_controller')->references('id')->on('finance_charts_of_accounts');
            $table->foreign('disposal_income')->references('id')->on('finance_charts_of_accounts');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('finance_fixed_asset_main');
    }
};
