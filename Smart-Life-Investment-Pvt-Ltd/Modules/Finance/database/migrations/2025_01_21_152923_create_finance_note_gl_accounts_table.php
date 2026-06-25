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
        Schema::create('finance_note_gl_accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('note_id')->constrained('finance_notes');
            $table->foreignId('gl_id')->nullable()->constrained('finance_charts_of_accounts');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('finance_note_gl_accounts');
    }
};
