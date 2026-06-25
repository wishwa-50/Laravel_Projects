<?php

namespace Modules\Admin\database\seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\Occupation;
use Modules\Admin\app\Models\Villages;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\ConsoleOutput;

class OccupationsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $csvFilePath = base_path("Modules/Admin/database/seeders/occupation.csv");
        $totalRows = count(file($csvFilePath)) - 1;
        $csvFile = fopen($csvFilePath, 'r');
        $firstline = true;

        $output = new ConsoleOutput();
        $progressBar = new ProgressBar($output, $totalRows - 1);
        $progressBar->start();

        while (($data = fgetcsv($csvFile, 2000, ",")) !== FALSE) {
            if (!$firstline) {
                Occupation::create([
                    'occupation' => $data[1],
                ]);
            }
            $firstline = false;
            $progressBar->advance();
        }
        fclose($csvFile);

        $progressBar->finish();
        $output->writeln("\nSeeding Completed!");
    }

}
