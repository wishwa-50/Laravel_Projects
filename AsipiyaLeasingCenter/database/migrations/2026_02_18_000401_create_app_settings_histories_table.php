<?php

use App\Models\AppSettings;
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
        Schema::create('app_settings_histories', function (Blueprint $table) {
            $table->id();
            $table->timestamp('date_time')->useCurrent();
            $table->json('previous_data')->nullable();
            $table->json('new_data')->nullable();
            $table->foreignIdFor(AppSettings::class)->constrained('app_settings');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('app_settings_histories');
    }
};
