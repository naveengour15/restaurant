<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('cr_roles')->insert([
            [
                'id' => 1,
                'name'   => 'Admin',
                'status' => 'Active',
                'created_at' => now(),
                'updated_at' => null,
                'deleted_at' => null,
            ],
            [
                'id' => 2,
                'name' => 'Supervisor',
                'status' => 'Active',
                'created_at' => now(),
                'updated_at' => null,
                'deleted_at' => null,
            ],
            [
                'id' => 3,
                'name' => 'Cashier',
                'status' => 'Active',
                'created_at' => now(),
                'updated_at' => null,
                'deleted_at' => null,
            ],
            [
                'id' => 4,
                'name' => 'Chef',
                'status' => 'Active',
                'created_at' => now(),
                'updated_at' => null,
                'deleted_at' => null,
            ],
            [
                'id' => 5,
                'name' => 'Waiter',
                'status' => 'Active',
                'created_at' => now(),
                'updated_at' => null,
                'deleted_at' => null,
            ],
            [
                'id' => 6,
                'name' => 'Delivery',
                'status' => 'Active',
                'created_at' => now(),
                'updated_at' => null,
                'deleted_at' => null,
            ],
            [
                'id' => 7,
                'name'       => 'Accountant',
                'status'     => 'Active',
                'created_at' => now(),
                'updated_at' => null,
                'deleted_at' => null
            ],
            [
                'id' => 8,
                'name'       => 'Manager',
                'status'     => 'Active',
                'created_at' =>  now(),
                'updated_at' =>  null,
                'deleted_at' =>  null
            ],
        ]);
    }
}