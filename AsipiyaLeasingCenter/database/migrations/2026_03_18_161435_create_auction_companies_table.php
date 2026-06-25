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
        Schema::create('auction_companies', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('contact_no_1', 20)->nullable();
            $table->string('contact_no_2', 20)->nullable();
            $table->string('contact_person')->nullable();
            $table->text('address')->nullable();
            $table->text('note')->nullable();

            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('auction_companies');
    }
};
