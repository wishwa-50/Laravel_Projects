<?php

namespace Modules\Hr\database\seeders;

use Illuminate\Database\Seeder;
use Modules\Hr\app\Models\Location;

class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $locations = [
            "Location 1",
            "Location 2",
            "Location 3",
        ];

        foreach ($locations as $item) {
            if (!Location::where('name', $item)->exists()) {
                Location::create([
                    'name' => $item,
                ]);
            }
        }
    }
}
