<?php

namespace Database\Seeders;

use App\Models\CommissionRate;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CommissionRatesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $rates = [
            ['commission_type_id' => 1, 'hierarchy_id' => 1, 'rate' => 1.00],
            ['commission_type_id' => 1, 'hierarchy_id' => 2, 'rate' => 1.50],
            ['commission_type_id' => 1, 'hierarchy_id' => 3, 'rate' => 2.50],
            ['commission_type_id' => 1, 'hierarchy_id' => 4, 'rate' => 3.50],
            ['commission_type_id' => 1, 'hierarchy_id' => 5, 'rate' => 12.00],

            ['commission_type_id' => 2, 'hierarchy_id' => 1, 'rate' => 0.25],
            ['commission_type_id' => 2, 'hierarchy_id' => 2, 'rate' => 0.50],
            ['commission_type_id' => 2, 'hierarchy_id' => 3, 'rate' => 0.50],
            ['commission_type_id' => 2, 'hierarchy_id' => 4, 'rate' => 0.50],
            ['commission_type_id' => 2, 'hierarchy_id' => 5, 'rate' => 5.00],

            ['commission_type_id' => 3, 'hierarchy_id' => 1, 'rate' => 0.25],
            ['commission_type_id' => 3, 'hierarchy_id' => 2, 'rate' => 0.50],
            ['commission_type_id' => 3, 'hierarchy_id' => 3, 'rate' => 0.50],
            ['commission_type_id' => 3, 'hierarchy_id' => 4, 'rate' => 0.50],
            ['commission_type_id' => 3, 'hierarchy_id' => 5, 'rate' => 10.00],

            ['commission_type_id' => 4, 'hierarchy_id' => 1, 'rate' => 0.75],
            ['commission_type_id' => 4, 'hierarchy_id' => 2, 'rate' => 1.00],
            ['commission_type_id' => 4, 'hierarchy_id' => 3, 'rate' => 3.00],
            ['commission_type_id' => 4, 'hierarchy_id' => 4, 'rate' => 5.00],
            ['commission_type_id' => 4, 'hierarchy_id' => 5, 'rate' => 20.00],



        ];

        $createdCount = 0;
        $updatedCount = 0;
        $totalCount = count($rates);

        foreach ($rates as $rate) {
            try {
                $record = CommissionRate::updateOrCreate(
                    ['commission_type_id' => $rate['commission_type_id'], 'hierarchy_id' => $rate['hierarchy_id'], 'rate' => $rate['rate']],
                    ['commission_type_id' => $rate['commission_type_id'], 'hierarchy_id' => $rate['hierarchy_id'], 'rate' => $rate['rate']]
                );
                if ($record->wasRecentlyCreated) {
                    $createdCount++;
                } else {
                    $updatedCount++;
                }
            } catch (\Throwable $th) {
                $this->command->error("<fg=red>Error seeding '{$rate['name']}': " . $th->getMessage() . '</>');
            }
        }

        $this->command->info("<fg=green>Total: {$createdCount} records created, {$updatedCount} records updated.</>");
        $this->command->info("<fg=blue>Seeding completed successfully for {$totalCount} Hierarchies.</>");
    }
    }

