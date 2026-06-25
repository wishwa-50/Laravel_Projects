<?php

namespace Database\Seeders;

use App\Models\Api\V1\District;
use Illuminate\Database\Seeder;

class DistrictSeeder extends Seeder
{
    public function run()
    {
        $districts = [
            // Western Province
            ['province_id' => 1, 'name' => 'Colombo'],
            ['province_id' => 1, 'name' => 'Gampaha'],
            ['province_id' => 1, 'name' => 'Kalutara'],

            // Central Province
            ['province_id' => 2, 'name' => 'Kandy'],
            ['province_id' => 2, 'name' => 'Matale'],
            ['province_id' => 2, 'name' => 'Nuwara Eliya'],

            // Southern Province
            ['province_id' => 3, 'name' => 'Galle'],
            ['province_id' => 3, 'name' => 'Matara'],
            ['province_id' => 3, 'name' => 'Hambantota'],

            // Northern Province
            ['province_id' => 4, 'name' => 'Jaffna'],
            ['province_id' => 4, 'name' => 'Mannar'],
            ['province_id' => 4, 'name' => 'Vavuniya'],
            ['province_id' => 4, 'name' => 'Mullaitivu'],
            ['province_id' => 4, 'name' => 'Kilinochchi'],

            // Eastern Province
            ['province_id' => 5, 'name' => 'Batticaloa'],
            ['province_id' => 5, 'name' => 'Ampara'],
            ['province_id' => 5, 'name' => 'Trincomalee'],

            // North Western Province
            ['province_id' => 6, 'name' => 'Kurunegala'],
            ['province_id' => 6, 'name' => 'Puttalam'],

            // North Central Province
            ['province_id' => 7, 'name' => 'Anuradhapura'],
            ['province_id' => 7, 'name' => 'Polonnaruwa'],

            // Uva Province
            ['province_id' => 8, 'name' => 'Badulla'],
            ['province_id' => 8, 'name' => 'Moneragala'],

            // Sabaragamuwa Province
            ['province_id' => 9, 'name' => 'Rathnapura'],
            ['province_id' => 9, 'name' => 'Kegalle'],
        ];

        $createdCount = 0;
        $updatedCount = 0;
        $totalCount = count($districts);

        foreach ($districts as $district) {
            try {
                $record = District::updateOrCreate(
                    ['province_id' => $district['province_id'], 'name' => $district['name']],
                    ['name' => $district['name'], 'province_id' => $district['province_id']]
                );
                if ($record->wasRecentlyCreated) {
                    $createdCount++;
                } else {
                    $updatedCount++;
                }
            } catch (\Throwable $th) {
                $this->command->error("<fg=red>Error seeding '{$district['name']}': ".$th->getMessage().'</>');
            }
        }

        $this->command->info("<fg=green>Total: {$createdCount} records created, {$updatedCount} records updated.</>");
        $this->command->info("<fg=blue>Seeding completed successfully for {$totalCount} Districts.</>");
    }
}
