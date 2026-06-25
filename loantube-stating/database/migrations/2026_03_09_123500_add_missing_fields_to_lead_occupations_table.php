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
        Schema::table('lead_occupations', function (Blueprint $table) {
            $table->decimal('latitude', 18, 15)->nullable()->after('longitude');
            $table->decimal('longitude', 18, 15)->nullable()->change();
            $table->string('city')->nullable()->after('business_address_01');
            $table->string('province')->nullable()->after('city');
            $table->foreignId('business_category_id')->nullable()->after('lead_id')->constrained('business_categories');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lead_occupations', function (Blueprint $table) {
            $table->dropForeign(['business_category_id']);
            $table->dropColumn(['latitude', 'city', 'province', 'business_category_id']);
            $table->decimal('longitude', 10, 6)->nullable()->change();
        });
    }
};
