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
        Schema::create('salary_change_for_period_additions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('salary_change_for_period_id')->constrained('salary_change_for_periods')->name('salary_change_for_period_id_for_additions_foreign');
            $table->foreignId('salary_addition_id')->constrained('salary_additions');
            $table->decimal('addition_amount', 10, 2);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('salary_change_for_period_additions');
    }
};
