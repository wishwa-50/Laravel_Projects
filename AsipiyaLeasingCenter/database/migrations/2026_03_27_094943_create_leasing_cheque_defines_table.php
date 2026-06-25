<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leasing_cheque_defines', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('customer_leasing_id');
            $table->string('title')->nullable();
            $table->decimal('total_amount', 15, 2)->nullable();
            $table->decimal('balance_amount', 15, 2)->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('customer_leasing_id')
                  ->references('id')
                  ->on('customer_leasing')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leasing_cheque_defines');
    }
};
