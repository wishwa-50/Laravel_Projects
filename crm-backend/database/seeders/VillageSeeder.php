<?php

namespace Database\Seeders;

use App\Models\Api\V1\Village;
use Illuminate\Database\Seeder;

class VillageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $csvFile = fopen(base_path('database/seeders/csv/villages.csv'), 'r');
        $firstline = true;

        $createdCount = 0;
        $updatedCount = 0;
        $totalCount = 0;

        while (($data = fgetcsv($csvFile, 2000, ',')) !== false) {
            if (! $firstline) {
                try {
                    $record = Village::updateOrCreate(
                        ['city_id' => $data[0], 'name' => $data[1]],
                        [
                            'name' => $data[1],
                            'city_id' => $data[0],
                        ]
                    );

                    if ($record->wasRecentlyCreated) {
                        $createdCount++;
                    } else {
                        $updatedCount++;
                    }
                } catch (\Throwable $th) {
                    $this->command->error("<fg=red>Error seeding '{$data[1]}': ".$th->getMessage().'</>');
                    break;
                }
            }
            $firstline = false;
            $totalCount++;
        }
        fclose($csvFile);

        $this->command->info("<fg=green>Total: {$createdCount} records created, {$updatedCount} records updated.</>");
        $this->command->info("<fg=blue>Seeding completed successfully for {$totalCount} Villages.</>");
    }
}
