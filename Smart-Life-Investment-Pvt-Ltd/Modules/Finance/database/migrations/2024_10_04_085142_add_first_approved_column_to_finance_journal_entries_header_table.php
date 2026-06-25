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
        Schema::table('finance_journal_entries_header', function (Blueprint $table) {
            $table->tinyInteger('first_approve_status')->nullable()->comment('0-Rejected, 1-Approved')->after('updated_date');
            $table->integer('first_approved_by')->nullable(true)->after('first_approve_status');
            $table->dateTime('first_approved_date')->nullable(true)->after('first_approved_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('finance_journal_entries_header', function (Blueprint $table) {
            $table->dropColumn(['first_approve_status', 'first_approved_by', 'first_approved_date']);
        });
    }
};
