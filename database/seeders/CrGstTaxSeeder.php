<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CrGstTaxSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('cr_gst_taxes')->insert([
            [
                'id' => 1,
                'tenant_id' => null,
                'name' => 'CGST + SGST',
                'percentage' => 18.00,
                'type' => null,
                'created_at' => now(),
                'updated_at' => now(),
                'deleted_at' => null,
                'updated_by_id' => null,
                'updated_by_name' => null,
                'updated_by_role_id' => null,
                'status' => 'Active',
            ]
        ]);
    }
}
