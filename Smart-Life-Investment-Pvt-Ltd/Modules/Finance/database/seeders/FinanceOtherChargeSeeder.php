<?php

namespace Modules\Finance\database\seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Modules\Finance\app\Models\FinanceOtherCharge;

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
