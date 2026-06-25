<?php

namespace Modules\Finance\database\seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Modules\Finance\app\Models\FinanceNote;

class FinanceNoteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jsonPath = base_path('public/database/finance/notes.json');

        if (File::exists($jsonPath)) {
            $json = File::get($jsonPath);
            $financeNotes = json_decode($json, true);

            foreach ($financeNotes as $financeNote) {
                FinanceNote::create([
                    'id' => $financeNote['id'],
                    'name' => $financeNote['name'],
                    'note_no' => $financeNote['note_no'],
                    'status' => $financeNote['status'],
                ]);
            }

            $this->command->info('FinanceNoteSeeder: Seeding completed successfully.');
        } else {
            $this->command->error("The file does not exist at path: {$jsonPath}");
        }
    }
}
