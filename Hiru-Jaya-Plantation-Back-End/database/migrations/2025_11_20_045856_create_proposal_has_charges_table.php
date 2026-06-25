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
        Schema::create('proposal_has_charges', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('proposal_id');
                $table->foreign('proposal_id')->references('id')->on('proposals');
            $table->enum('payment_type', ['installment_plan', 'full_payment']);
            $table->decimal('total_amount',15,2);
            $table->decimal('first_installment',15,2)->default(0.00)->nullable();
            $table->decimal('settled_amount',15,2)->default(0.00);
            $table->unsignedInteger('installment_number')->default(0);
            $table->date('next_due_date')->nullable();
            $table->enum('status', ['pending','partial','paid'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('proposal_has_charges');
    }
};
