<?php

use App\Models\CustomerSavingAccount;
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
        Schema::create('saving_account_logs', function (Blueprint $table) {
            $table->id();

            $table->dateTime('date_time');
            $table->string('type');          // deposit / withdraw / interest / adjustment
            $table->string('type_id')->nullable(); // reference id (payment_id, loan_id, etc)
            $table->string('description')->nullable();

            $table->decimal('credit', 12, 2)->default(0);
            $table->decimal('debit', 12, 2)->default(0);
            $table->decimal('balance', 12, 2)->default(0);

            $table->foreignIdFor(CustomerSavingAccount::class)
                ->constrained()
                ->cascadeOnDelete();

            $table->unsignedBigInteger('created_by')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('saving_account_logs');
    }
};
