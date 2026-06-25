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
        Schema::create('customer_drafts', function (Blueprint $table) {
            $table->id();
            $table->string('nic')->nullable();
            $table->string('name')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->float('longitude')->nullable();
            $table->float('latitude')->nullable();
            $table->string('address')->nullable();
            $table->string('contact_no')->nullable();
            $table->dateTime('created_date_time');
            $table->dateTime('updated_date_time');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_drafts');
    }
};
