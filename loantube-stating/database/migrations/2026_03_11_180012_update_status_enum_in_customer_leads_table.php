<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('customer_leads', function (Blueprint $table) {
            $table->enum('status', [
                'pending',
                'pending-approved',
                'agreement-signed',
                'loan-issued',
                'rejected',
                'approve-for-first-visit-in-progress',
                'approved-for-first-visit',
                'approve-for-second-visit-in-progress',
                'approved-for-second-visit',
                'document-sigining-in-progress',
                'document-siginig-complete',
                'agreement-sigining-in-progress',
                'agreement-sigining-complete',
                'mapped-to-customer'
            ])->default('pending')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('customer_leads', function (Blueprint $table) {
            $table->enum('status', [
                'pending',
                'pending-approved',
                'agreement-signed',
                'loan-issued',
                'rejected',
                'approve-for-first-visit-in-progress',
                'approved-for-first-visit',
                'approve-for-second-visit-in-progress',
                'approved-for-second-visit',
                'document-sigining-in-progress',
                'document-siginig-complete',
                'mapped-to-customer'
            ])->default('pending')->change();
        });
    }
};
