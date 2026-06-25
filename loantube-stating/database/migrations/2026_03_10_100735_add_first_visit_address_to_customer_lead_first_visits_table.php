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
        Schema::table('customer_lead_first_visits', function (Blueprint $table) {
            $table->text('first_visit_address')->nullable()->after('location_mismatch_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('customer_lead_first_visits', function (Blueprint $table) {
            $table->dropColumn('first_visit_address');
        });
    }
};
