<?php

namespace Database\Seeders;
use App\Enums\VehicleTypeStatus;
use App\Models\Api\V1\Vehicle;
use App\Models\Api\V1\VehicleType;
use Illuminate\Database\Seeder;

class VehicleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       // Create or update vehicle type
       $vehicleType = VehicleType::updateOrCreate(
        ['name' => 'Lorry'],
        [
            'description' => 'Vehicle for transporting goods',
            'status' => 'active',
        ]
    );

        $vehicles = [
            [
                'name' => 'Tata LPT 1618',
                'model_number' => 'LRY-101',
            ],
            [
                'name' => 'Ashok Leyland Ecomet',
                'model_number' => 'LRY-102',
            ],
            [
                'name' => 'Isuzu NPR',
                'model_number' => 'LRY-103',
            ],
            [
                'name' => 'Mitsubishi Fuso Canter',
                'model_number' => 'LRY-104',
            ],
            [
                'name' => 'Mahindra Blazo X 28',
                'model_number' => 'LRY-105',
            ],
        ];
         // Insert each vehicle
         foreach ($vehicles as $vehicle) {
            Vehicle::updateOrCreate(
                [
                    'name' => $vehicle['name'].'-'.$vehicle['model_number'],
                ],
                [   'capacity'=> 10000, // Assuming capacity in kg
                    'vehicle_type_id' => $vehicleType->id,
                    'description' => 'Vehicle for transporting goods',
                ]
            );
        }

    }
}
