<?php

use App\Enums\ExpenseStatus;
use App\Models\Api\V1\ExpensesType;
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
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignIdFor(ExpensesType::class)->constrained();
            $table->decimal('amount', 15, 2);
            $table->date('date');
            $table->text('remarks');
            $table->string('status', 10)->default(ExpenseStatus::PENDING);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
