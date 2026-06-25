<?php

use App\Models\CustomerLoan;
use App\Models\DueSkip;
use App\Models\Installments;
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
        Schema::create('installment_skips', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(CustomerLoan::class)->constrained();
            $table->foreignIdFor(Installments::class)->constrained();
            $table->foreignIdFor(DueSkip::class)->constrained();
            $table->date('old_installment_date');
            $table->date('new_installment_date');
            $table->date('old_collection_date');
            $table->date('new_collection_date');
            $table->date('old_penalty_date');
            $table->date('new_penalty_date');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('installment_skips');
    }
};
