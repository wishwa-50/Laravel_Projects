<?php

use App\Models\DueSkip;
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
        Schema::create('costomized_skip_dates', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(DueSkip::class)->constrained(); 
            $table->date('skip_date');
            $table->longText('reason')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('costomized_skip_dates');
    }
};
