<?php

namespace Database\Seeders\Finance_Seeders;

use App\Models\FinanceOtherCharge;
use Illuminate\Database\Seeder;


class FinanceOtherChargeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $other_charges = [
            [
                'name' => 'Stamp Duty',
                'model' => 'customer_receipt',
            ],
            [
                'name' => 'Service Tax',
                'model' => 'customer_receipt',
            ],
        ];

        FinanceOtherCharge::insert($other_charges);
    }
}
