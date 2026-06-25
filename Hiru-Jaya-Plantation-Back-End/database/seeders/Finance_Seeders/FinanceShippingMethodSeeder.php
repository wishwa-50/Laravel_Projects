<?php

namespace Database\Seeders\Finance_Seeders;

use App\Models\FinanceShippingMethod;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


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
