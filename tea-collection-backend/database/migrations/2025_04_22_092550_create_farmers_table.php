<?php

use App\Enums\FarmerStatus;
use App\Enums\PaymentMethod;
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
        Schema::create('farmers', function (Blueprint $table) {
            $table->id();
            $table->string('code', 10)->nullable();
            $table->string('first_name', 50);
            $table->string('last_name', 50)->nullable();
            $table->string('nic', 20);
            $table->string('mobile', 15);
            $table->string('email', 50)->nullable();
            $table->string('payment_method')->default(PaymentMethod::CASH);
            $table->string('nic_copy', 100)->nullable();
            $table->string('status', 10)->default(FarmerStatus::ACTIVE);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('farmers');
    }
};
