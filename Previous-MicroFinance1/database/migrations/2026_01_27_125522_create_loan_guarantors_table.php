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
        Schema::create('loan_guarantors', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('customer_loan_id');
            $table->unsignedBigInteger('customer_id');
            $table->unsignedBigInteger('routs_id');
            $table->unsignedBigInteger('center_id');
            $table->unsignedBigInteger('groups_id');
            $table->string('type', 45)->nullable()->comment("cross customer\nguaranter\nfamily_member\n");
            $table->timestamps();
            $table->softDeletes();

            
            // Indexes
            $table->index('customer_loan_id', 'fk_loan_guarantor_customer_loan1');
            $table->index('customer_id', 'fk_loan_guarantor_customer1');
            $table->index('routs_id', 'fk_loan_guarantor_routs1');
            $table->index('center_id', 'fk_loan_guarantor_center1');
            $table->index('groups_id', 'fk_loan_guarantor_groups1');

            // Foreign Keys
            $table->foreign('customer_loan_id', 'fk_loan_guarantor_customer_loan1')
                ->references('id')->on('customer_loans')
                ->onDelete('no action')
                ->onUpdate('no action');

            $table->foreign('customer_id', 'fk_loan_guarantor_customer1')
                ->references('id')->on('customers')
                ->onDelete('no action')
                ->onUpdate('no action');

            $table->foreign('routs_id', 'fk_loan_guarantor_routs1')
                ->references('id_route')->on('routes')
                ->onDelete('no action')
                ->onUpdate('no action');

            $table->foreign('center_id', 'fk_loan_guarantor_center1')
                ->references('id')->on('centers')
                ->onDelete('no action')
                ->onUpdate('no action');

            $table->foreign('groups_id', 'fk_loan_guarantor_groups1')
                ->references('id')->on('groups')
                ->onDelete('no action')
                ->onUpdate('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loan_guarantors');
    }
};
