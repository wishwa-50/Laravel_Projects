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
        Schema::create('customer_lead_agreement_signings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_lead_id')->constrained('customer_leads')->onDelete('cascade');
            $table->date('agreement_signing_date')->nullable();
            $table->json('photos')->nullable();
            $table->string('location')->nullable();
            $table->text('comment')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_lead_agreement_signings');
    }
};
