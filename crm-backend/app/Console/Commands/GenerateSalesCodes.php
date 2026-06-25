<?php

namespace App\Console\Commands;

use App\Models\SalesPerson;
use Illuminate\Console\Command;

class GenerateSalesCodes extends Command
{
protected $signature = 'salesperson:generate-codes';
//php artisan salesperson:generate-codes
    protected $description = 'Generate sales codes for existing sales people';

    public function handle()
    {
        $salesPeople = SalesPerson::whereNull('sales_code')->get();

        foreach ($salesPeople as $salesPerson) {
            $prefix = "SLSP";
            $namePart = strtoupper(substr(preg_replace('/\s+/', '', $salesPerson->full_name), 0, 3));
            $salesPerson->sales_code = $prefix . '-' . $salesPerson->id . '-' . $namePart;
            $salesPerson->save();

            $this->info("Generated code for ID {$salesPerson->id}: {$salesPerson->sales_code}");
        }

        $this->info("All missing sales codes generated!");
        return 0;
    }
}
