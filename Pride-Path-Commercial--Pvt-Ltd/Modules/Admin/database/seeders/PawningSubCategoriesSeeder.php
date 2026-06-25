<?php

namespace Modules\Admin\database\seeders;

use Modules\Admin\app\Models\ArticleCondition;
use Illuminate\Database\Seeder;
use Modules\Admin\app\Models\PawningCategory;
use Modules\Admin\app\Models\PawningKT;
use Modules\Admin\app\Models\PawningSubCategory;

class PawningSubCategoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data2 = [
            [
                'pawning_category_id' => 1,
                'code' => '1',
                'name' => 'CHAIN with pendent'
            ],
            [
                'pawning_category_id' => 1,
                'code' => '01-2',
                'name' => 'chain with a stone pendent'
            ],
            [
                'pawning_category_id' => 1,
                'code' => '01-3',
                'name' => 'chain with pendants'
            ],
            [
                'pawning_category_id' => 1,
                'code' => '01-4',
                'name' => 'Box chain'
            ],
            [
                'pawning_category_id' => 1,
                'code' => '01-5',
                'name' => 'Box chain with apendant'
            ],
            [
                'pawning_category_id' => 1,
                'code' => '01-6',
                'name' => 'Box chain with a stone pendent'
            ],
            [
                'pawning_category_id' => 1,
                'code' => '01-7',
                'name' => 'Box chain with a coin appendant'
            ],
            [
                'pawning_category_id' => 1,
                'code' => '01-8',
                'name' => 'Diamond Chain'
            ],
            [
                'pawning_category_id' => 1,
                'code' => '01-9',
                'name' => 'Diamond Chain with a pendent'
            ],
            [
                'pawning_category_id' => 1,
                'code' => '01-10',
                'name' => 'Diamond Chain with a stone pendent'
            ],
            [
                'pawning_category_id' => 1,
                'code' => '01-11',
                'name' => 'Diamond Chain with a coin appendant'
            ],
            [
                'pawning_category_id' => 1,
                'code' => '01-12',
                'name' => 'SP Chain'
            ],
            [
                'pawning_category_id' => 1,
                'code' => '01-13',
                'name' => 'SP Chain with a pendant'
            ],
            [
                'pawning_category_id' => 1,
                'code' => '01-14',
                'name' => 'SP Chain with a stone pendant'
            ],
            [
                'pawning_category_id' => 1,
                'code' => '01-15',
                'name' => 'SP Chain with a coin pendant'
            ],
            [
                'pawning_category_id' => 1,
                'code' => '01-16',
                'name' => 'ALBERT Chain'
            ],
            [
                'pawning_category_id' => 1,
                'code' => '01-17',
                'name' => 'LARA Chain'
            ],
            [
                'pawning_category_id' => 1,
                'code' => '01-18',
                'name' => 'LARA Chain'
            ],
            [
                'pawning_category_id' => 1,
                'code' => '01-19',
                'name' => 'LINK Chain'
            ],
            [
                'pawning_category_id' => 1,
                'code' => '01-20',
                'name' => 'FLAT Chain'
            ],
            [
                'pawning_category_id' => 1,
                'code' => '01-21',
                'name' => 'MACHINE CUT Chain'
            ],
            [
                'pawning_category_id' => 1,
                'code' => '01-22',
                'name' => 'TUBE Chain'
            ],
            [
                'pawning_category_id' => 1,
                'code' => '01-23',
                'name' => 'ROPE Chain'
            ],
            [
                'pawning_category_id' => 1,
                'code' => '01-24',
                'name' => 'SAWADI Chain'
            ],
            [
                'pawning_category_id' => 2,
                'code' => '02-1',
                'name' => 'RING with stones'
            ],
            [
                'pawning_category_id' => 2,
                'code' => '02-02',
                'name' => 'RING with Enamel'
            ],
            [
                'pawning_category_id' => 2,
                'code' => '02-03',
                'name' => 'RING with Spray'
            ],
            [
                'pawning_category_id' => 2,
                'code' => '02-04',
                'name' => 'RING with a pearl'
            ],
            [
                'pawning_category_id' => 2,
                'code' => '02-05',
                'name' => 'RING'
            ],
            [
                'pawning_category_id' => 1,
                'code' => '01-25',
                'name' => 'CHAIN'
            ],
            [
                'pawning_category_id' => 2,
                'code' => '02-06',
                'name' => 'RING ATHU'
            ],
            [
                'pawning_category_id' => 2,
                'code' => '02-07',
                'name' => 'RING with Alikendi'
            ],
            [
                'pawning_category_id' => 3,
                'code' => '03-01',
                'name' => 'BANGLE With Stone'
            ],
            [
                'pawning_category_id' => 3,
                'code' => '03-02',
                'name' => 'BANGLE With Enamel'
            ],
            [
                'pawning_category_id' => 3,
                'code' => '03-03',
                'name' => 'BANGLE With Spray'
            ],
            [
                'pawning_category_id' => 3,
                'code' => '03-04',
                'name' => 'BANGLE With Alikendi'
            ],
            [
                'pawning_category_id' => 3,
                'code' => '03-05',
                'name' => 'BANGLE With balls'
            ],
            [
                'pawning_category_id' => 3,
                'code' => '03-06',
                'name' => 'BANGLE - Baby'
            ],
            [
                'pawning_category_id' => 4,
                'code' => '04-01',
                'name' => 'BRACELET with a Pendent'
            ],
            [
                'pawning_category_id' => 4,
                'code' => '4.02',
                'name' => 'BRACELET with Tassels'
            ],
            [
                'pawning_category_id' => 4,
                'code' => '04-03',
                'name' => 'BRACELET with stones'
            ],
            [
                'pawning_category_id' => 4,
                'code' => '04-04',
                'name' => 'BRACELET'
            ],
            [
                'pawning_category_id' => 4,
                'code' => '04-05',
                'name' => 'BRACELET with Balls'
            ],
            [
                'pawning_category_id' => 3,
                'code' => '03-07',
                'name' => 'BANGLE'
            ],
            [
                'pawning_category_id' => 5,
                'code' => '05-01',
                'name' => 'EARRING'
            ],
            [
                'pawning_category_id' => 5,
                'code' => '05-02',
                'name' => 'EARRING with Stone'
            ],
            [
                'pawning_category_id' => 5,
                'code' => '05-03',
                'name' => 'EARRING with Tassels'
            ],
            [
                'pawning_category_id' => 5,
                'code' => '05-04',
                'name' => 'EARRING with Pearls'
            ],
            [
                'pawning_category_id' => 6,
                'code' => '06-01',
                'name' => 'ANKLET'
            ],
            [
                'pawning_category_id' => 6,
                'code' => '06-02',
                'name' => 'ANCLET with Tassels'
            ],
            [
                'pawning_category_id' => 6,
                'code' => '06-03',
                'name' => 'ANCLET with Stones'
            ],
            [
                'pawning_category_id' => 7,
                'code' => '07-01',
                'name' => 'GYPSYS'
            ],
            [
                'pawning_category_id' => 7,
                'code' => '07-02',
                'name' => 'GYPSYS WITH Balls'
            ],
            [
                'pawning_category_id' => 7,
                'code' => '07-03',
                'name' => 'GYPSYS with Tassels'
            ],
            [
                'pawning_category_id' => 7,
                'code' => '07-04',
                'name' => 'GYPSYS with Stone'
            ],
            [
                'pawning_category_id' => 8,
                'code' => '08-01',
                'name' => 'NECKLAS'
            ],
            [
                'pawning_category_id' => 8,
                'code' => '08-02',
                'name' => 'NECKLAS with stones'
            ],
            [
                'pawning_category_id' => 8,
                'code' => '08-03',
                'name' => 'NECKLAS with tassels'
            ],
            [
                'pawning_category_id' => 8,
                'code' => '08-04',
                'name' => 'NECKLAS with balls'
            ],
            [
                'pawning_category_id' => 8,
                'code' => '08-05',
                'name' => 'NECKLAS with pearls'
            ],
            [
                'pawning_category_id' => 9,
                'code' => '09-01',
                'name' => 'PENDENT'
            ],
            [
                'pawning_category_id' => 9,
                'code' => '09-02',
                'name' => 'PENDENT with stones'
            ],
            [
                'pawning_category_id' => 9,
                'code' => '09-03',
                'name' => 'PENDENT with Tussels'
            ],
            [
                'pawning_category_id' => 9,
                'code' => '09-04',
                'name' => 'PENDENT with a pearl'
            ],
            [
                'pawning_category_id' => 9,
                'code' => '09-05',
                'name' => 'SURA'
            ],
            [
                'pawning_category_id' => 9,
                'code' => '09-06',
                'name' => 'Coin Pendent'
            ],
            [
                'pawning_category_id' => 10,
                'code' => '10-01',
                'name' => 'PANCHAYUDA'
            ],
            [
                'pawning_category_id' => 10,
                'code' => '10-02',
                'name' => 'PANCHAYUDA with stone'
            ]
        ];

        $ubCategory = PawningSubCategory::insert($data2);
    }
}
