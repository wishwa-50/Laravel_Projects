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
        Schema::create('customer_lead_first_visits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_lead_id')->constrained('customer_leads')->onDelete('cascade');
            $table->string('first_visit_handed_over_document')->nullable();
            $table->date('first_visit_sheduled_date')->nullable();
            $table->date('first_visit_visited_date')->nullable();
            $table->string('first_visit_latitude')->nullable();
            $table->string('first_visit_longitude')->nullable();
            $table->string('location_mismatch_status')->nullable();
            $table->boolean('first_visit_visited')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_lead_first_visits');
    }
};
