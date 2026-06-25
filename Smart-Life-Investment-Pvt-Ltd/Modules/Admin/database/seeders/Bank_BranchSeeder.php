<?php

namespace Modules\Admin\database\seeders;


use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Modules\Admin\app\Models\Bank;
use Modules\Admin\app\Models\BankBranch;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\ConsoleOutput;

class Bank_BranchSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jsonPath = base_path('/public/database/branch/branches.json');

        if (File::exists($jsonPath)) {
            $json = File::get($jsonPath);
            $branches = json_decode($json, true);

            $totalCount = count($branches);
            $output = new ConsoleOutput();
            $progressBar = new ProgressBar($output, $totalCount);
            $progressBar->start();
            
            foreach ($branches as $branch) {
                $bank=Bank::where('bank_code',$branch['bankID'])->first();
                BankBranch::create([
                    'bank_id' => $bank->id,
                    'bank_branch_code' => $branch['ID'],
                    'bank_branch_name' => $branch['name']
                ]);
                $progressBar->advance();
            }
            $progressBar->finish();
            $this->command->info('BankSeeder: Seeding completed successfully.');
        } else {
            $this->command->error("The file does not exist at path: {$jsonPath}");
        }
    }
}
