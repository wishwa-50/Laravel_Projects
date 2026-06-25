<?php

namespace Database\Seeders;

use App\Models\Api\V1\City;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $csvFile = fopen(base_path('database/seeders/csv/cities.csv'), 'r');
        $firstline = true;

        $createdCount = 0;
        $updatedCount = 0;
        $totalCount = 0;

        while (($data = fgetcsv($csvFile, 2000, ',')) !== false) {
            if (! $firstline) {
                try {
                    $record = City::updateOrCreate(
                        ['district_id' => $data[0], 'name' => $data[1]],
                        [
                            'name' => $data[1],
                            'district_id' => $data[0],
                        ]
                    );

                    if ($record->wasRecentlyCreated) {
                        $createdCount++;
                    } else {
                        $updatedCount++;
                    }
                } catch (\Throwable $th) {
                    $this->command->error("<fg=red>Error seeding '{$data[1]}': ".$th->getMessage().'</>');
                }
            }
            $firstline = false;
            $totalCount++;
        }
        fclose($csvFile);

        $this->command->info("<fg=green>Total: {$createdCount} records created, {$updatedCount} records updated.</>");
        $this->command->info("<fg=blue>Seeding completed successfully for {$totalCount} Cities.</>");
    }
}
