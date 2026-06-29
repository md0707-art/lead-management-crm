<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'code'   => 'ADMIN',
                'name'   => 'Administrator',
                'status' => 1,
            ],
            [
                'code'   => 'WAITER',
                'name'   => 'Waiter',
                'status' => 1,
            ],
            [
                'code'   => 'CUSTOMER',
                'name'   => 'Customer',
                'status' => 1,
            ],
            [
                'code'   => 'CHEF',
                'name'   => 'Chef',
                'status' => 1,
            ],
        ];

        foreach ($roles as $role) {
            Role::create($role);
        }
    }
}
