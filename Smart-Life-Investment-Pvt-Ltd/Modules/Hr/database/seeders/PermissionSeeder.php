<?php

namespace Database\Seeders;

use Exception;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        try {
            $csvFilePath = base_path("database/seeders/permissions.csv");

            if (file_exists($csvFilePath)) {
                $csvFile = fopen($csvFilePath, 'r');

                fgetcsv($csvFile);

                while (($data = fgetcsv($csvFile, 2000, ",")) !== false) {
                    Permission::updateOrCreate(
                        ['name' => trim($data[1])],
                        ['guard_name' => trim($data[2])]
                    );
                }

                fclose($csvFile);
            } else {
                throw new \Exception("CSV file not found: " . $csvFilePath);
            }
        } catch (Exception $e) {
            dd($e);
        }
    }
}
