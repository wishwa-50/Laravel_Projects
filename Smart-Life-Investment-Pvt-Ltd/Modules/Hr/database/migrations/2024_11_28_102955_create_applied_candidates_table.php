<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Hr\app\Enums\CandidateStatus;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('applied_candidates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vacancy_id')->constrained('vacancies');
            $table->string('name');
            $table->string('nic');
            $table->string('address');
            $table->string('phone_no');
            $table->string('email');
            $table->string('cv')->nullable();
            $table->string('cover_letter')->nullable();
            $table->date('applied_date');
            $table->enum('status', array_column(CandidateStatus::cases(), 'value'))->default(CandidateStatus::PENDING->value);
            $table->string('remarks')->nullable();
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
        Schema::dropIfExists('applied_candidates');
    }
};
