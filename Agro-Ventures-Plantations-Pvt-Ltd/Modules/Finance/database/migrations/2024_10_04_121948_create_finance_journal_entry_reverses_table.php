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
        Schema::create('finance_journal_entry_reverses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('journal_entry_id');
            $table->unsignedBigInteger('reversed_by');
            $table->timestamp('reversed_at');
            $table->tinyInteger('reversed_status')->default(1)->comment('1-reversed');
            $table->string('comment')->nullable();
            $table->string('ip')->nullable();
            $table->integer('ref_no')->nullable();
            $table->tinyInteger('first_approve_status')->nullable()->comment('0-rejected, 1-approved');
            $table->unsignedInteger('first_approved_by')->nullable();
            $table->timestamp('first_approved_at')->nullable();
            $table->tinyInteger('approve_status')->nullable()->comment('0-rejected, 1-approved');
            $table->unsignedInteger('approved_by')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->unsignedInteger('rejected_by')->nullable();
            $table->timestamp('rejected_at')->nullable();
            $table->string('reason')->nullable();
            $table->foreign('journal_entry_id')->references('id')->on('finance_journal_entries_header');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('finance_journal_entry_reverses');
    }
};
