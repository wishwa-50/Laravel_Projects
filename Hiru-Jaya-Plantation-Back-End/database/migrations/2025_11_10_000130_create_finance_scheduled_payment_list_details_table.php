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
        Schema::create('finance_scheduled_payment_list_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('scheduled_payment_list_id')->constrained('finance_scheduled_payment_lists', 'id')->name('fk_scheduled_payment_lists');
            $table->foreignId('to_branch_id')->nullable()->constrained('branches');
            $table->foreignId('debit_gl_id')->constrained('finance_charts_of_accounts');
            $table->decimal('amount', 15, 2)->default(0);
            $table->string('reference')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('finance_scheduled_payment_list_details');
    }
};
