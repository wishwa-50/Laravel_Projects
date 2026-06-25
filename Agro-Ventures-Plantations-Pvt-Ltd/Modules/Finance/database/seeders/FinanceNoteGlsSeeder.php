<?php

namespace Modules\Finance\database\seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Modules\Finance\app\Models\FinanceNoteGlAccount;

class FinanceNoteGlsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jsonPath = base_path('public/database/finance/notesGl.json');

        if (File::exists($jsonPath)) {
            $json = File::get($jsonPath);
            $financeNoteGls = json_decode($json, true);

            foreach ($financeNoteGls as $financeNoteGl) {
                FinanceNoteGlAccount::create([
                    'id' => $financeNoteGl['id'],
                    'note_id' => $financeNoteGl['note_id'],
                    'gl_id' => $financeNoteGl['gl_id'],
                ]);
            }

            $this->command->info('FinanceNoteGlsSeeder: Seeding completed successfully.');
        } else {
            $this->command->error("The file does not exist at path: {$jsonPath}");
        }
    }
}
