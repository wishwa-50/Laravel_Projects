<?php

use App\Enums\PolicyStatus;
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
        Schema::create('policies', function (Blueprint $table) {
            $table->id();
            $table->string('policy_code');
            $table->unsignedBigInteger('proposal_id');
                $table->foreign('proposal_id')->references('id')->on('proposals')->onDelete('cascade');
            $table->boolean('agreement_status')->default(false);
            $table->boolean('ownership_cerificate_status')->default(false);
            $table->date('agreement_issue_date')->nullable();
            $table->string('policy_status')->default(PolicyStatus::PROPOSAL_ISSUED->value)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('policies');
    }
};
