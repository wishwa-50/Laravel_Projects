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
            ['province_id' => 1, 'name' => 'Colombo', 'code' => 'CL'],
            ['province_id' => 1, 'name' => 'Gampaha', 'code' => 'GA'],
            ['province_id' => 1, 'name' => 'Kalutara', 'code' => 'KL'],

            // Central Province
            ['province_id' => 2, 'name' => 'Kandy', 'code' => 'KN'],
            ['province_id' => 2, 'name' => 'Matale', 'code' => 'ML'],
            ['province_id' => 2, 'name' => 'Nuwara Eliya', 'code' => 'NE'],

            // Southern Province
            ['province_id' => 3, 'name' => 'Galle', 'code' => 'GA'],
            ['province_id' => 3, 'name' => 'Matara', 'code' => 'MT'],
            ['province_id' => 3, 'name' => 'Hambantota', 'code' => 'HM'],

            // Northern Province
            ['province_id' => 4, 'name' => 'Jaffna', 'code' => 'JF'],
            ['province_id' => 4, 'name' => 'Mannar', 'code' => 'MN'],
            ['province_id' => 4, 'name' => 'Vavuniya', 'code' => 'VA'],
            ['province_id' => 4, 'name' => 'Mullaitivu', 'code' => 'MU'],
            ['province_id' => 4, 'name' => 'Kilinochchi', 'code' => 'KI'],

            // Eastern Province
            ['province_id' => 5, 'name' => 'Batticaloa', 'code' => 'BA'],
            ['province_id' => 5, 'name' => 'Ampara', 'code' => 'AM'],
            ['province_id' => 5, 'name' => 'Trincomalee', 'code' => 'TR'],

            // North Western Province
            ['province_id' => 6, 'name' => 'Kurunegala', 'code' => 'KU'],
            ['province_id' => 6, 'name' => 'Puttalam', 'code' => 'PU'],

            // North Central Province
            ['province_id' => 7, 'name' => 'Anuradhapura', 'code' => 'AN'],
            ['province_id' => 7, 'name' => 'Polonnaruwa', 'code' => 'PO'],

            // Uva Province
            ['province_id' => 8, 'name' => 'Badulla', 'code' => 'BA'],
            ['province_id' => 8, 'name' => 'Moneragala', 'code' => 'MO'],

            // Sabaragamuwa Province
            ['province_id' => 9, 'name' => 'Rathnapura', 'code' => 'RA'],
            ['province_id' => 9, 'name' => 'Kegalle', 'code' => 'KE'],
        ];

        $createdCount = 0;
        $updatedCount = 0;
        $totalCount = count($districts);

        foreach ($districts as $district) {
            try {
                $record = District::updateOrCreate(
                    ['province_id' => $district['province_id'], 'name' => $district['name'],'code'=>$district['code']],
                    ['name' => $district['name'], 'province_id' => $district['province_id'],'code'=>$district['code']]
                );
                if ($record->wasRecentlyCreated) {
                    $createdCount++;
                } else {
                    $updatedCount++;
                }
            } catch (\Throwable $th) {
                $this->command->error("<fg=red>Error seeding '{$district['name']}': " . $th->getMessage() . '</>');
            }
        }

        $this->command->info("<fg=green>Total: {$createdCount} records created, {$updatedCount} records updated.</>");
        $this->command->info("<fg=blue>Seeding completed successfully for {$totalCount} Districts.</>");
    }
}
