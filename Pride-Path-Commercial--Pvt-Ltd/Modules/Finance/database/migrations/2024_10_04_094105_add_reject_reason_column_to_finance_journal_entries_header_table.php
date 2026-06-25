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
            $table->tinyInteger('is_reversed')->nullable()->after('rejected_date');
            $table->string('reason')->nullable()->after('is_reversed');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('finance_journal_entries_header', function (Blueprint $table) {
            
        });
    }
};
