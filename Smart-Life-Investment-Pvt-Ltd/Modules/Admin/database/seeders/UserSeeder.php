<?php

namespace Modules\Admin\database\seeders;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Modules\Admin\app\Models\UserDetails;
use Modules\Admin\app\Models\Villages;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        User::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        User::create(
            [
                'name' => 'admin',
                'email' => 'admin@vitalone.lk',
                'password' => Hash::make('123'),
                'email_verified_at' => '2022-01-02 17:04:58',
                'avatar' => 'users/avatar-5.jpg',
                'branch_id' => null,
                'company_id' => 2,
                'module_id' => 2,
                'created_at' => now(),
                'created_by' => 1,
            ]
        );
        UserDetails::create(
            [
            'full_name' => 'Admin User',
            'nic' => '123456789V',
            'contact_no' => '0771234567',
            'dob' => '1990-05-12',
            'address' => '123 Main Street, Colombo',
            'designation_id' => 1,
            'joining_date' => '2022-01-01',
            'created_by' => 1,
            'user_id' => 1,
        ]);

        // User::create(
        //     [
        //         'name' => 'BM',
        //         'email' => 'bm@vitalone.lk',
        //         'password' => Hash::make('123'),
        //         'email_verified_at' => '2022-01-02 17:04:58',
        //         'avatar' => 'users/avatar-1.jpg',
        //         'branch_id' => 1,
        //         'created_at' => now(),
        //         'created_by' => 1,
        //     ]
        // );

        // UserDetails::create(
        //     [
        //         'full_name' => 'Branch Manager',
        //         'nic' => '123446789V',
        //         'contact_no' => '0772234567',
        //         'dob' => '1990-05-12',
        //         'address' => '123 Cross Street, Colombo 5',
        //         'designation_id' => 1,
        //         'joining_date' => '2022-01-01',
        //         'created_by' => 1,
        //         'user_id' => 1,
        //     ]
        // );
    }
}
