<?php

namespace Modules\Hr\database\seeders;

use Illuminate\Database\Seeder;
use Modules\Hr\app\Models\Province;

class ProvinceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $provinces = [
            ['province' => 'Western', 'created_by' => 1],
            ['province' => 'Central', 'created_by' => 1],
            ['province' => 'Southern', 'created_by' => 1],
            ['province' => 'Northern', 'created_by' => 1],
            ['province' => 'Eastern', 'created_by' => 1],
            ['province' => 'North Western', 'created_by' => 1],
            ['province' => 'North Central', 'created_by' => 1],
            ['province' => 'Uva', 'created_by' => 1],
            ['province' => 'Sabaragamuwa', 'created_by' => 1],
        ];
        
        foreach ($provinces as $province) {
            Province::firstOrCreate($province);
        }
    }
}
