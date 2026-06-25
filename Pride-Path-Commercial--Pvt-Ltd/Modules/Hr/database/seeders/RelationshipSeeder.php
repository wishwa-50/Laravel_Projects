<?php

namespace Modules\Hr\database\seeders;

use Illuminate\Database\Seeder;
use Modules\Hr\app\Models\Relationship;

class RelationshipSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $relationships = [
            "Father",
            "Mother",
            "Sister",
            "Brother",
            "Husband",
            "Wife",
        ];

        foreach ($relationships as $item) {
            if (!Relationship::where('name', $item)->exists()) {
                Relationship::create([
                    'name' => $item,
                ]);
            }
        }
    }
}
