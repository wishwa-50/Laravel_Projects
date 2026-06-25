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
        Schema::create('finance_other_supplier_payment_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('other_supplier_payment_id')->constrained('finance_other_supplier_payments', 'id')->name('fk_other_supplier_payment');
            $table->foreignId('to_branch_id')->nullable()->constrained('branches');
            $table->decimal('amount', 15, 2);
            $table->foreignId('debit_gl_id')->constrained('finance_charts_of_accounts');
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
        Schema::dropIfExists('finance_other_supplier_payment_details');
    }
};
