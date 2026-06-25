<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leasing_cheque_define_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('leasing_cheque_define_id');
            $table->string('payee_name')->nullable();
            $table->string('nic_br_no')->nullable();
            $table->string('instructions')->nullable();
            $table->decimal('payment_amount', 15, 2)->nullable();
            $table->string('bank_name')->nullable();
            $table->string('branch_name')->nullable();
            $table->string('account_number')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('leasing_cheque_define_id')
                  ->references('id')
                  ->on('leasing_cheque_defines')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leasing_cheque_define_items');
    }
};
