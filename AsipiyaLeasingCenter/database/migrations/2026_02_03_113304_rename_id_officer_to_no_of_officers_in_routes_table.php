<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Route;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('routes', function (Blueprint $table) {
            $table->integer('no_of_officers')->default(0)->after('id_officer');
        });

        // Backfill data
        $routes = Route::all();
        foreach ($routes as $route) {
            $count = $route->routeHasOfficers()->count();
            $route->update(['no_of_officers' => $count]);
        }

        Schema::table('routes', function (Blueprint $table) {
            $table->dropColumn('id_officer');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('routes', function (Blueprint $table) {
            // Restore id_officer (assuming string based on previous context, or integer/bigInteger depending on user system.
            // Given standard Laravel User IDs are usually BigInt, but context mentions 'external ID' which implies string.
            // Previous code used string logic.
            $table->string('id_officer')->nullable();
        });

        Schema::table('routes', function (Blueprint $table) {
            $table->dropColumn('no_of_officers');
        });
    }
};
