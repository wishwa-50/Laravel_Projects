<?php

use App\Enums\UserStatus;
use App\Enums\UserType;
use App\Models\Api\V1\UserDevice;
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
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone')->nullable()->after('email');
            $table->string('user_type')->default(UserType::WEB)->after('phone');
            $table->string('status')->default(UserStatus::ACTIVE)->after('user_type');
            $table->string('profile_photo_path', 2048)->nullable()->after('status');
            $table->unsignedBigInteger('designation_id')->nullable()->after('profile_photo_path');
            $table->foreign('designation_id')->references('id')->on('designations');
            $table->unsignedBigInteger('warehouse_id')->nullable()->after('designation_id');
            $table->foreign('warehouse_id')->references('id')->on('warehouses');
            $table->string('last_login_device')->nullable()->after('warehouse_id');
            $table->timestamp('last_login_at')->nullable()->after('last_login_device');
            $table->string('app_version')->nullable()->after('last_login_at');
            $table->unsignedBigInteger('user_device_id')->nullable()->after('app_version');
            $table->foreign('user_device_id')->references('id')->on('user_devices');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
