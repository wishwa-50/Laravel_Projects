<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\PlantPlan;
use Illuminate\Database\Seeder;

class PlantPlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         // Array of Sri Lankan provinces
        $plans = [
            ['name' => 'Plant Plan','price_per_plant' => 1900.00],
            ['name' => 'Tree Plan','price_per_plant' => 50000.00],
            ['name' => 'Land Plan','price_per_plant' => 0.00],
        ];

        $createdCount = 0;
        $updatedCount = 0;
        $totalCount = count($plans);

        foreach ($plans as $plan) {
            try {
                $record = PlantPlan::updateOrCreate(
                    ['name' => $plan['name'],'price_per_plant' => $plan['price_per_plant']],
                    ['name' => $plan['name'], 'price_per_plant' => $plan['price_per_plant']]
                );

                if ($record->wasRecentlyCreated) {
                    $createdCount++;
                } else {
                    $updatedCount++;
                }
            } catch (\Exception $e) {
                $this->command->error("<fg=red>Error seeding '{$plan['name']}': ".$e->getMessage().'</>');
            }
        }

        // Display the totals with success color
        $this->command->info("<fg=green>Total: {$createdCount} records created, {$updatedCount} records updated.</>");
        $this->command->info("<fg=blue>Seeding completed successfully for {$totalCount} plans.</>");
    }
}
