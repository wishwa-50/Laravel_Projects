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
        Schema::table('finance_note_gl_accounts', function (Blueprint $table) {
            $table->dropForeign(['gl_id']);
            $table->dropColumn('gl_id');
            $table->foreignId('category_id')->nullable()->after('note_id')->constrained('finance_categories');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('finance_note_gl_accounts', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropColumn('category_id');
            $table->foreignId('gl_id')->nullable()->after('note_id')->constrained('finance_charts_of_accounts');
        });
    }
};
