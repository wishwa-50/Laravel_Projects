<?php

namespace Modules\Admin\database\seeders;

use Modules\Admin\app\Models\ArticleCondition;
use Illuminate\Database\Seeder;
use Modules\Admin\app\Models\PawningKT;
use Modules\Admin\app\Models\PawningTypes;

class PawningTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        PawningTypes::create(['pawning_type' => 'Gold']);
    }
}
