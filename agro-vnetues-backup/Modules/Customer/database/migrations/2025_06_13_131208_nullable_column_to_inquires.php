<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Admin\app\Models\Titles;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customer_inquiries', function (Blueprint $table) {
            $table->foreignIdFor(Titles::class)->nullable()->change();
            $table->string('mobile_no')->nullable()->change();
            $table->longText('residential_address')->nullable()->change();
            $table->enum('gender', ['male','female','other'])->nullable()->change();
            $table->enum('marital_status', ['single','married','unmarried','widowed','divorced','separated'])->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('customer_inquiries', function (Blueprint $table) {
            $table->foreignIdFor(Titles::class)->nullable(false)->change();
            $table->string('mobile_no')->nullable(false)->change();
            $table->longText('residential_address')->nullable(false)->change();
            $table->enum('gender', ['male','female','other'])->nullable(false)->change();
            $table->enum('marital_status', ['single','married','unmarried','widowed','divorced','separated'])->nullable(false)->change();
        });
    }
};

