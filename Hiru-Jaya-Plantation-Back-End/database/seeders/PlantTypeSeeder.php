<?php

namespace Database\Seeders;

use App\Models\PlantType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\PlantPlan;
use Illuminate\Database\Seeder;

class PlantTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         // Array of Sri Lankan provinces
        $types = [
            ['name' => 'SANDALWOOD'],
        ];

        $createdCount = 0;
        $updatedCount = 0;
        $totalCount = count($types);

        foreach ($types as $type) {
            try {
                $record = PlantType::updateOrCreate(
                    ['name' => $type['name']],
                    ['name' => $type['name']]
                );

                if ($record->wasRecentlyCreated) {
                    $createdCount++;
                } else {
                    $updatedCount++;
                }
            } catch (\Exception $e) {
                $this->command->error("<fg=red>Error seeding '{$type['name']}': ".$e->getMessage().'</>');
            }
        }

        // Display the totals with success color
        $this->command->info("<fg=green>Total: {$createdCount} records created, {$updatedCount} records updated.</>");
        $this->command->info("<fg=blue>Seeding completed successfully for {$totalCount} types.</>");
    }
}
