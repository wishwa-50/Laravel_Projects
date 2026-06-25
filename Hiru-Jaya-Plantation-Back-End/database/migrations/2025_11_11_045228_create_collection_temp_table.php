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
        Schema::create('collection_temp', function (Blueprint $table) {
            $table->id();
            $table->string('collector_name');
            $table->date('collection_date');
            $table->string('description');
            $table->decimal('amount', 15, 2);
            $table->unsignedBigInteger('entered_by');
                $table->foreign('entered_by')->references('id')->on('users');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('collection_temp');
    }
};
