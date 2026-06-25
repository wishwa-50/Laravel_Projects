<?php

namespace Database\Seeders\HRM_Seeders;

use App\Models\HRM\Location;
use Illuminate\Database\Seeder;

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
