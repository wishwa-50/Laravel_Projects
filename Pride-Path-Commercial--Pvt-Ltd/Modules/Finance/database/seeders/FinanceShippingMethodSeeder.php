<?php

namespace Modules\Finance\database\seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Modules\Finance\app\Models\FinanceShippingMethod;

class FinanceShippingMethodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $shipping_methods = [
            [
                'name' => 'Air Freight',
                'description' => 'Air freight shipping method',
            ],
            [
                'name' => 'Express Shipping',
                'description' => 'Express shipping method',
            ],
            [
                'name' => 'Free Shipping',
                'description' => 'Free shipping method',
            ],
            [
                'name' => 'Local Shipping',
                'description' => 'Local shipping method',
            ],
        ];

        FinanceShippingMethod::insert($shipping_methods);
    }
}
