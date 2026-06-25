<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {

        $users = [
            [
                'name' => 'Developer Admin',
                'email' => 'devadmin@vitalone.lk',
                'username' => 'devadmin@vitalone.lk',
                'password' => 'devadmin@123',
                'company_id' => 1,
                'module_id' => 1,
                'role' => 'Super Admin'
            ],
            [
                'name' => 'Super Admin',
                'email' => 'superadmin@vitalone.lk',
                'username' => 'superadmin@vitalone.lk',
                'password' => '123',
                'company_id' => 2,
                'module_id' => 2,
                'role' => 'Super Admin'
            ],
            [
                'name' => 'Admin',
                'email' => 'admin@vitalone.lk',
                'username' => 'admin@vitalone.lk',
                'password' => '123',
                'company_id' => 2,
                'module_id' => 2,
                'role' => 'Admin'
            ],
            [
                'name' => 'HR Admin',
                'email' => 'hradmin@vitalone.lk',
                'username' => 'hradmin@vitalone.lk',
                'password' => '123',
                'company_id' => 2,
                'module_id' => 2,
                'role' => 'Admin'
            ],
            [
                'name' => 'Branch Manager',
                'email' => 'branchmanager@vitalone.lk',
                'username' => 'branchmanager@vitalone.lk',
                'password' => '123',
                'company_id' => 2,
                'module_id' => 2,
                'role' => 'Branch Manager'
            ]
        ];

        foreach ($users as $userData) {
            $user = User::updateOrCreate(
                ['email' => $userData['email']],
                [
                    'name' => $userData['name'],
                    'username' => $userData['username'],
                    'password' => Hash::make($userData['password']),
                    'company_id' => $userData['company_id'],
                    'module_id' => $userData['module_id']
                ]
            );

            // Assign Role if not already assigned
            if (!$user->hasRole($userData['role'])) {
                $user->assignRole($userData['role']);
            }
        }
    }
}
