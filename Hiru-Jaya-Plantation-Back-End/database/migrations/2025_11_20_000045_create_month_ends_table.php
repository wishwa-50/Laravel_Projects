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
        Schema::create('month_ends', function (Blueprint $table) {
            $table->id();
            $table->integer('year');
            $table->integer('month');
            $table->unsignedBigInteger('company_id');
            $table->date('schedule_date');
            $table->date('run_date')->nullable();
            $table->enum('status', ['pending', 'by_system', 'by_user'])->default('pending');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->foreign('company_id')->references('id')->on('companies');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('month_ends');
    }
};
