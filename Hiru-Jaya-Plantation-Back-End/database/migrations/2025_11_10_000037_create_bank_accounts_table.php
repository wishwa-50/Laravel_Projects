<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Enums\BankAccountType;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bank_accounts', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('bank_id');
                    $table->foreign('bank_id')
                        ->references('id')
                        ->on('banks')
                        ->cascadeOnDelete();

            $table->unsignedBigInteger('bank')->nullable();
                    $table->foreign('bank')
                        ->references('id')
                        ->on('banks')
                        ->cascadeOnDelete();

            $table->string('account_name')->nullable();

            $table->unsignedBigInteger('gl_id')->nullable();
                    $table->foreign('gl_id')->references('id')->on('finance_charts_of_accounts');

            $table->unsignedBigInteger('branch_id')->nullable();
                    $table->foreign('branch_id')->references('id')->on('branches');

            $table->string('bank_code');

            $table->unsignedBigInteger('bank_branch_id');
            $table->foreign('bank_branch_id')
                  ->references('id')
                  ->on('bank_branches');

            $table->string('bank_branch_code');
            $table->string('account_type');
            $table->string('account_number')->unique();
            $table->integer('opening_balance')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bank_accounts');
    }
};
