<?php

namespace Database\Seeders;

use App\Models\Api\V1\Province;
use Illuminate\Database\Seeder;

class ProvinceSeeder extends Seeder
{
    public function run()
    {
        // Array of Sri Lankan provinces
        $provinces = [
            ['name' => 'Western Province'],
            ['name' => 'Central Province'],
            ['name' => 'Southern Province'],
            ['name' => 'Northern Province'],
            ['name' => 'Eastern Province'],
            ['name' => 'North Western Province'],
            ['name' => 'North Central Province'],
            ['name' => 'Uva Province'],
            ['name' => 'Sabaragamuwa Province'],
        ];

        $createdCount = 0;
        $updatedCount = 0;
        $totalCount = count($provinces);

        foreach ($provinces as $province) {
            try {
                $record = Province::updateOrCreate(
                    ['name' => $province['name']],
                    ['name' => $province['name']]
                );

                if ($record->wasRecentlyCreated) {
                    $createdCount++;
                } else {
                    $updatedCount++;
                }
            } catch (\Exception $e) {
                $this->command->error("<fg=red>Error seeding '{$province['name']}': ".$e->getMessage().'</>');
            }
        }

        // Display the totals with success color
        $this->command->info("<fg=green>Total: {$createdCount} records created, {$updatedCount} records updated.</>");
        $this->command->info("<fg=blue>Seeding completed successfully for {$totalCount} provinces.</>");
    }
}
