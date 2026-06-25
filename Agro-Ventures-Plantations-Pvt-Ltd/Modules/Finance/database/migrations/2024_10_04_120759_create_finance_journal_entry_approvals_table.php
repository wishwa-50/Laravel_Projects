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
        Schema::create('finance_journal_entry_approvals', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('journal_entry_id');
            $table->unsignedBigInteger('user_id');
            $table->timestamp('datetime');
            $table->tinyInteger('approved_status')->comment('0-reject, 1-approved');
            $table->string('comment')->nullable();
            $table->string('ip')->nullable();
            $table->tinyInteger('approval')->nullable()->comment('1-first, 2-second');
            $table->foreign('journal_entry_id')->references('id')->on('finance_journal_entries_header');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('finance_journal_entry_approvals');
    }
};
