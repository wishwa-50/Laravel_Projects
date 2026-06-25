<?php

namespace Modules\Admin\database\seeders;

use Illuminate\Database\Seeder;
use Modules\Admin\app\Models\AdminGS;
use Modules\Admin\app\Models\Cities;
use Modules\Admin\app\Models\District;
use Modules\Admin\app\Models\Province;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\ConsoleOutput;

class GSDSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $csvFilePath = base_path("Modules/Admin/database/seeders/Data  for Seeders - GSD.csv");
        $totalRows = count(file($csvFilePath)) - 1;
        $csvFile = fopen($csvFilePath, 'r');
        $firstline = true;

        $output = new ConsoleOutput();
        $progressBar = new ProgressBar($output, $totalRows - 1);
        $progressBar->start();

        while (($data = fgetcsv($csvFile, 2000, ",")) !== FALSE) {
            if (!$firstline) {
                AdminGS::create([
                    'province_id' => $data[0],
                    'district_id' => $data[2],
                    'city_id' => $data[4],
                    'gnd_code' => $data[6],
                    'gnd_name' => $data[7],
                ]);
                // print_r($data);
                $progressBar->advance();
            }
            $firstline = false;
        }
        fclose($csvFile);

        $progressBar->finish();
        $output->writeln("\nSeeding Completed!");
    }
}
