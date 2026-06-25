<?php

namespace Modules\Finance\database\seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Modules\Finance\app\Models\FinanceReasonCategory;

class FinanceReasonCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $reasons = [
            [
                'name' => 'Damaged Goods',
                'model' => 'GoodsReturnNote',
                'reason_type' => 'return',
                'status' => 1,
            ],
            [
                'name' => 'Defective Items',
                'model' => 'GoodsReturnNote',
                'reason_type' => 'return',
                'status' => 1,
            ],
            [
                'name' => 'Incorrect Item Delivered',
                'model' => 'GoodsReturnNote',
                'reason_type' => 'return',
                'status' => 1,
            ],
            [
                'name' => 'Quality Not as Expected',
                'model' => 'GoodsReturnNote',
                'reason_type' => 'return',
                'status' => 1,
            ],
            [
                'name' => 'Excess Quantity Delivered',
                'model' => 'GoodsReturnNote',
                'reason_type' => 'return',
                'status' => 1,
            ],
            [
                'name' => 'Short Expiry Date',
                'model' => 'GoodsReturnNote',
                'reason_type' => 'return',
                'status' => 1,
            ],
            [
                'name' => 'Order Canceled',
                'model' => 'GoodsReturnNote',
                'reason_type' => 'return',
                'status' => 1,
            ],
            [
                'name' => 'Wrong Specification',
                'model' => 'GoodsReturnNote',
                'reason_type' => 'return',
                'status' => 1,
            ],
            [
                'name' => 'Price Discrepancy',
                'model' => 'GoodsReturnNote',
                'reason_type' => 'return',
                'status' => 1,
            ],
            [
                'name' => 'Packaging Issue',
                'model' => 'GoodsReturnNote',
                'reason_type' => 'return',
                'status' => 1,
            ],
            [
                'name' => 'Late Delivery',
                'model' => 'GoodsReturnNote',
                'reason_type' => 'return',
                'status' => 1,
            ],
            [
                'name' => 'Duplicate Delivery',
                'model' => 'GoodsReturnNote',
                'reason_type' => 'return',
                'status' => 1,
            ],
            [
                'name' => 'Customer Return',
                'model' => 'GoodsReturnNote',
                'reason_type' => 'return',
                'status' => 1,
            ]
        ];

        foreach ($reasons as $reason) {
            FinanceReasonCategory::create($reason);
        }
    }
}
