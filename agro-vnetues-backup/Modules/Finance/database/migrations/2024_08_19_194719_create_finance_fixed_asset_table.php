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
        Schema::create('finance_fixed_asset', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('branch_id')->nullable(true);
            $table->unsignedBigInteger('item_id')->nullable(true);
            $table->unsignedBigInteger('grn_item_id')->nullable(true);
            $table->string('name', 150);
            $table->unsignedBigInteger('sub_category_id');
            $table->integer('qty');
            $table->decimal('cost_amount', 15, 2);
            $table->date('purchase_date');
            $table->integer('depreciation_method');
            $table->integer('life_time');
            $table->decimal('depreciation_amount', 15, 2);
            $table->date('last_depreciation_date')->nullable(true);
            $table->unsignedBigInteger('gl_cost_id');
            $table->unsignedBigInteger('depreciation_id');
            $table->unsignedBigInteger('accumilated_depreciation_id');
            $table->decimal('accumilated_depreciation_amount', 15, 2)->default(0);
            $table->integer('created_by')->unsigned();
            $table->dateTime('created_date');
            $table->integer('updated_by')->nullable(true);
            $table->dateTime('updated_date')->nullable(true);
            $table->tinyInteger('status')->default(1);
            $table->integer('approved_by')->nullable(true);
            $table->dateTime('approved_date')->nullable(true);
            $table->integer('rejected_by')->nullable(true);
            $table->dateTime('rejected_date')->nullable(true);
            $table->integer('deleted_by')->nullable(true);
            $table->softDeletes();
            $table->timestamps();
            $table->foreign('branch_id')->references('id')->on('branches');
            $table->foreign('item_id')->references('id')->on('finance_products');
            $table->foreign('sub_category_id')->references('id')->on('finance_fixed_asset_sub');
            $table->foreign('gl_cost_id')->references('id')->on('finance_charts_of_accounts');
            $table->foreign('depreciation_id')->references('id')->on('finance_charts_of_accounts');
            $table->foreign('accumilated_depreciation_id')->references('id')->on('finance_charts_of_accounts');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('finance_fixed_asset');
    }
};
