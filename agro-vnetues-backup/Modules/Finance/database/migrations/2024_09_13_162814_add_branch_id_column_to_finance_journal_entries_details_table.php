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
        Schema::table('finance_journal_entries_details', function (Blueprint $table) {
            
        });

        Schema::table('finance_journal_entries_header', function (Blueprint $table) {
            $table->dropForeign('finance_journal_entries_header_branch_id_foreign');
            $table->dropColumn('branch_id');
        });

        Schema::table('finance_journal_entries_details', function (Blueprint $table) {
            $table->unsignedBigInteger('branch_id')->nullable()->after('journal_entry_id');
            $table->foreign('branch_id')->references('id')->on('branches');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('finance_journal_entries_details', function (Blueprint $table) {
            
        });
    }
};
