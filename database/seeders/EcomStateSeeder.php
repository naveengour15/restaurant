<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EcomStateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       DB::table('states')->insert([
        // States
        ['name' => 'Andhra Pradesh', 'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Arunachal Pradesh', 'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Assam', 'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Bihar', 'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Chhattisgarh', 'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Goa', 'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Gujarat', 'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Haryana', 'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Himachal Pradesh', 'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Jharkhand', 'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Karnataka', 'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Kerala', 'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Madhya Pradesh', 'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Maharashtra', 'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Manipur', 'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Meghalaya', 'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Mizoram', 'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Nagaland', 'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Odisha', 'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Punjab', 'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Rajasthan', 'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Sikkim', 'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Tamil Nadu', 'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Telangana', 'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Tripura', 'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Uttar Pradesh', 'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Uttarakhand', 'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'West Bengal', 'status' => 'active', 'created_at' => now(), 'updated_at' => now()],

        // Union Territories
        ['name' => 'Andaman and Nicobar Islands', 'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Chandigarh', 'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Dadra and Nagar Haveli and Daman and Diu', 'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Delhi', 'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Jammu and Kashmir', 'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Ladakh', 'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Lakshadweep', 'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Puducherry', 'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
    ]);

    }
}
