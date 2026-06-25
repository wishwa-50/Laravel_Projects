<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Hierarchy;

class HierarchySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $hierarchies = [
            ['name' => 'Zonal Manager', 'code' => 'ZM', 'order' => 1],
            ['name' => 'Regional Manager', 'code' => 'RM', 'order' => 2],
            ['name' => 'Branch Manager', 'code' => 'BM', 'order' => 3],
            ['name' => 'Sales Manager', 'code' => 'SM', 'order' => 4],
            ['name' => 'Sales Person Officer', 'code' => 'SPO', 'order' => 5],

        ];

        $createdCount = 0;
        $updatedCount = 0;
        $totalCount = count($hierarchies);

        foreach ($hierarchies as $hierarchiy) {
            try {
                $record = Hierarchy::updateOrCreate(
                    ['name' => $hierarchiy['name'], 'code' => $hierarchiy['code'], 'order' => $hierarchiy['order']],
                    ['name' => $hierarchiy['name'], 'code' => $hierarchiy['code'], 'order' => $hierarchiy['order']]
                );
                if ($record->wasRecentlyCreated) {
                    $createdCount++;
                } else {
                    $updatedCount++;
                }
            } catch (\Throwable $th) {
                $this->command->error("<fg=red>Error seeding '{$hierarchiy['name']}': " . $th->getMessage() . '</>');
            }
        }

        $this->command->info("<fg=green>Total: {$createdCount} records created, {$updatedCount} records updated.</>");
        $this->command->info("<fg=blue>Seeding completed successfully for {$totalCount} Hierarchies.</>");
    }
}
