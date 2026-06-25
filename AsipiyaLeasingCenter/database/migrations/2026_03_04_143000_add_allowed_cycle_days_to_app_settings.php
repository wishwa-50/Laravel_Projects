<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('app_settings', function (Blueprint $blueprint) {
            $blueprint->json('allowed_cycle_days')->nullable()->after('collection_type');
        });
    }

    public function down()
    {
        Schema::table('app_settings', function (Blueprint $blueprint) {
            $blueprint->dropColumn('allowed_cycle_days');
        });
    }
};
