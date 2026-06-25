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
        Schema::table('leasing_yard_has_facilities', function (Blueprint $table) {
            $table->string('auction_phone')->nullable()->after('auction_location');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('leasing_yard_has_facilities', function (Blueprint $table) {
             $table->dropColumn('auction_phone');
        });
    }
};
