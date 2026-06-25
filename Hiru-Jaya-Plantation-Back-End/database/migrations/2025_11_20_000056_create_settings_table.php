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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies');
            $table->string('logo')->nullable();
            $table->string('title')->nullable();
            $table->string('description')->nullable();
            $table->string('copyright')->nullable();
            $table->string('contact_no')->nullable();
            $table->string('currency')->nullable();
            $table->string('symbol')->nullable();
            $table->string('email')->nullable();
            $table->string('address')->nullable();
            $table->string('address_2')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
