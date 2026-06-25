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
            $table->string('bus_address_line_1')->nullable();
            $table->string('bus_address_line_2')->nullable();
            $table->string('bus_address_line_3')->nullable();
            $table->string('bus_province')->nullable();
            $table->string('bus_city')->nullable();
            $table->decimal('bus_latitude', 10, 8)->nullable();
            $table->decimal('bus_longitude', 11, 8)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('customer_leads', function (Blueprint $table) {
            $table->dropColumn([
                'bus_address_line_1',
                'bus_address_line_2',
                'bus_address_line_3',
                'bus_province',
                'bus_city',
                'bus_latitude',
                'bus_longitude',
            ]);
        });
    }
};
