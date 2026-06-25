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
        Schema::create('odometer_records_comments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('odometer_record_id');
            $table->unsignedBigInteger('user_id');
            $table->string('comment');
            $table->foreign('odometer_record_id')->references('id')->on('daily_odometer_verifications')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('odometer_records_comments');
    }
};
