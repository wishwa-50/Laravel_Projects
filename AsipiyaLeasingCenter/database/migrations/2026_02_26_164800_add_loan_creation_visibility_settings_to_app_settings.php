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
        Schema::table('app_settings', function (Blueprint $table) {
            $table->boolean('loan_creation_show_officer_details')->default(true)->after('disbursement_transfer_mods');
            $table->boolean('loan_creation_show_product_details')->default(true)->after('loan_creation_show_officer_details');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('app_settings', function (Blueprint $table) {
            $table->dropColumn(['loan_creation_show_officer_details', 'loan_creation_show_product_details']);
        });
    }
};
