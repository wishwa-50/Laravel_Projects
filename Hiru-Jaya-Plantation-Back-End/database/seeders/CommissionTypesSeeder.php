<?php

namespace Database\Seeders;

use App\Models\CommissionType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CommissionTypesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $commission_types = [
            ['name' => 'Plant'],
            ['name' => 'Tree Offer Monthly'],
            ['name' => 'Tree Offer 3,5,10'],
            ['name' => 'Tree Installment'],
        ];

        $createdCount = 0;
        $updatedCount = 0;
        $totalCount = count($commission_types);

        foreach ($commission_types as $commission_type) {
            try {
                $record = CommissionType::updateOrCreate(
                    ['name' => $commission_type['name']],
                    ['name' => $commission_type['name']]
                );
                if ($record->wasRecentlyCreated) {
                    $createdCount++;
                } else {
                    $updatedCount++;
                }
            } catch (\Throwable $th) {
                $this->command->error("<fg=red>Error seeding '{$commission_type['name']}': " . $th->getMessage() . '</>');
            }
        }

        $this->command->info("<fg=green>Total: {$createdCount} records created, {$updatedCount} records updated.</>");
        $this->command->info("<fg=blue>Seeding completed successfully for {$totalCount} Hierarchies.</>");
    }
}

