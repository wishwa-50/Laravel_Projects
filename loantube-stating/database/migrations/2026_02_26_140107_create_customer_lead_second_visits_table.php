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
        Schema::create('customer_lead_second_visits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_lead_id')->constrained('customer_leads')->onDelete('cascade');
            $table->string('second_visit_location')->nullable();
            $table->json('photos')->nullable();
            $table->text('comment')->nullable();
            $table->decimal('approve_amount', 15, 2)->nullable();
            $table->decimal('customer_stock_value', 15, 2)->nullable();
            $table->date('second_visit_visitted_date')->nullable();
            $table->date('second_visit_visited_date')->nullable();
            $table->string('second_visit_aprroval_status')->nullable();
            $table->text('selfy_of_the_second_visit_location')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_lead_second_visits');
    }
};
