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
        Schema::create('customer_lead_has_comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_lead_id')->constrained('customer_leads')->onDelete('cascade');
            $table->unsignedBigInteger('uploaded_user')->nullable(); // Could be constrained to users table, but keeping it flexible initially
            $table->text('text')->nullable();
            $table->string('stage')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_lead_has_comments');
    }
};
