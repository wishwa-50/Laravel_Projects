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
        Schema::create('interviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('applied_candidate_id')->constrained('applied_candidates');
            $table->foreignId('vacancy_id')->constrained('vacancies');
            $table->date('interview_date');
            $table->time('interview_time');
            $table->string('interview_location')->nullable();
            $table->foreignId('interview_type_id')->constrained('interview_types');
            $table->enum('status', ['pending', 'scheduled', 'attended', 'cancelled', 'passed', 'failed'])->default('pending');
            $table->text('interview_remarks')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');
            $table->foreignId('deleted_by')->nullable()->constrained('users');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('interviews');
    }
};
