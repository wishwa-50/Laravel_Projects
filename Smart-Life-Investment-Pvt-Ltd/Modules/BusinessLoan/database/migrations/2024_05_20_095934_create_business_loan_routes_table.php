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
        Schema::create('business_loan_routes', function (Blueprint $table) {
            $table->id();
            $table->string('route_name')->unique();
            $table->unsignedBigInteger('branch');
            $table->foreign('branch')->references('id')->on('branches');
            $table->unsignedBigInteger('village_from');
            $table->foreign('village_from')->references('id')->on('villages');
            $table->unsignedBigInteger('village_to');
            $table->foreign('village_to')->references('id')->on('villages');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->foreign('created_by')
                ->references('id')
                ->on('users');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('updated_by')
                ->references('id')
                ->on('users');
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->foreign('deleted_by')
                ->references('id')
                ->on('users');
            $table->unsignedBigInteger('fdo_id');
            $table->foreign('fdo_id')
                ->references('id')
                ->on('users');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('business_loan_routes');
    }
};
