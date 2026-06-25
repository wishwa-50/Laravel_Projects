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
        Schema::table('leasing_facility_approvals', function (Blueprint $table) {
            $table->enum('approved_status', ['pending', 'loan-verification', 'call-center','pm-approve', 'hoo-approve', 'bm-approve', 'rm-approve','reject'])->default('pending')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('leasing_facility_approvals', function (Blueprint $table) {

        });
    }
};
