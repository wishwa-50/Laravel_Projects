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

class UserDetailSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        UserDetails::create(
            [
                'full_name' => 'Super Admin',
                'nic' => '911111111V',
                'contact_no' => '0711111111',
                'dob' => '1991-04-21',
                'address' => 'vitaone',
                'designation_id' => 0,
                'joining_date' => '2024-01-01',
                'created_by' => 1,
                'user_id' => 1,
            ]
        );
        UserDetails::create(
            [
                'full_name' => 'Branch Manager',
                'nic' => '922222222V',
                'contact_no' => '0712222222',
                'dob' => '1992-08-10',
                'address' => 'vitaone',
                'designation_id' => 4,
                'joining_date' => '2024-01-01',
                'created_by' => 1,
                'user_id' => 2,
            ]
        );
    }
}
