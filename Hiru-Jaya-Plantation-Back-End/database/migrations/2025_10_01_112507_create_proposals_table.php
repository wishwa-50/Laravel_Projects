<?php

use App\Enums\ProposalStatus;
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
        Schema::create('proposals', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('customer_id');
                $table->foreign('customer_id')
                      ->references('id')
                      ->on('customers');

            $table->unsignedBigInteger('sales_person_id');
                $table->foreign('sales_person_id')
                      ->references('id')
                      ->on('sales_persons');

            $table->unsignedBigInteger('plant_plan_id');
                $table->foreign('plant_plan_id')
                      ->references('id')
                      ->on('plant_plans');

            $table->unsignedBigInteger('commission_type_id');
                $table->foreign('commission_type_id')
                      ->references('id')
                      ->on('commission_types');


            $table->unsignedBigInteger('plant_type_id');
                 $table->foreign('plant_type_id')
                       ->references('id')
                       ->on('plant_types');

            // $table->unsignedBigInteger('plant_state_id');
            //      $table->foreign('plant_state_id')
            //            ->references('id')
            //            ->on('plant_states');

            $table->integer('plant_quantity')->nullable();
            $table->integer('tree_quantity')->nullable();
            $table->decimal('land_acres')->nullable();

            $table->decimal('proposed_total_paymment',15,2);

            $table->string('payment_type');
            $table->integer('no_of_installments')->nullable();
            $table->decimal('first_installment')->nullable();
            $table->decimal('monthly_installment')->nullable();
            $table->string('nominee_full_name');
            $table->date('nominee_dob');
            $table->string('nominee_relationship');
            $table->string('nominee_nic');
            $table->longText('customer_signature');
            $table->string('status')->default(ProposalStatus::PENDING->value)->nullable();


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('proposals');
    }
};
