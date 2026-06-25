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
        Schema::create('finance_scheduled_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('from_branch_id')->nullable()->constrained('branches');
            $table->foreignId('supplier_id')->nullable()->constrained('finance_suppliers');
            $table->decimal('payment_amount', 15, 2);
            $table->enum('status',['pending', 'running', 'expired', 'stopped'])->default('pending');
            $table->enum('frequency', ['daily', 'weekly', 'monthly', 'yearly']);
            $table->date('start_date');
            $table->date('payment_date');
            $table->date('expiry_date')->default('9999-12-31');
            $table->boolean('is_variable')->default(false);
            $table->text('description');
            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');
            $table->tinyInteger('approve_status')->nullable()->comment('null-pending,1-approved,0-rejected');
            $table->text('approve_comment')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users');
            $table->timestamp('approved_at')->nullable();
            $table->foreignId('rejected_by')->nullable()->constrained('users');
            $table->timestamp('rejected_at')->nullable();
            $table->foreignId('deleted_by')->nullable()->constrained('users');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('finance_scheduled_payments');
    }
};
