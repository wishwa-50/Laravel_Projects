<?php

namespace Modules\Hr\database\seeders;

use Illuminate\Database\Seeder;
use Modules\Hr\app\Models\EpfRate;

class EpfSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $epfRates = [
            [
                'type' => 'epf_employee',
                'rate' => 0.08,
                'status' => true,
                'created_by' => 1,
            ],
            [
                'type' => 'epf_employer',
                'rate' => 0.12,
                'status' => true,
                'created_by' => 1,
            ],
            [
                'type' => 'etf_employer',
                'rate' => 0.03,
                'status' => true,
                'created_by' => 1,
            ]
        ];

        foreach ($epfRates as $item) {
            if (!EpfRate::where('type', $item['type'])->exists()) {
                EpfRate::create($item);
            }
        }
    }
}
