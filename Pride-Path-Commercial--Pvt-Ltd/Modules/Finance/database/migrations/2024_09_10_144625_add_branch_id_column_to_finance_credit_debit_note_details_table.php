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
        Schema::table('finance_credit_debit_note_header', function (Blueprint $table) {
            $table->dropForeign('finance_credit_debit_note_header_branch_id_foreign');
            $table->dropColumn('branch_id');
        });

        Schema::table('finance_credit_debit_note_details', function (Blueprint $table) {
            $table->unsignedBigInteger('branch_id')->nullable()->after('credit_debit_note_id');
            $table->foreign('branch_id')->references('id')->on('branches');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('finance_credit_debit_note_details', function (Blueprint $table) {
            
        });
    }
};
