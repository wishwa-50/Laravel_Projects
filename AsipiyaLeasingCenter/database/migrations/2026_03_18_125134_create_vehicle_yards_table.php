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
        Schema::create('vehicle_yards', function (Blueprint $table) {
            $table->id();
            $table->string('yard_name');
            $table->text('address')->nullable();
            $table->string('province')->nullable();
            $table->string('district')->nullable();
            $table->string('dsd')->nullable();
            $table->string('yard_contact_no', 20)->nullable();
            $table->string('contact_person')->nullable();
            $table->string('mobile_no', 20)->nullable();
            $table->boolean('status')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicle_yards');
    }
};
