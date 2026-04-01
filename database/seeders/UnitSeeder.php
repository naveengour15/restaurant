<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UnitSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('units')->insert([
            ['name' => 'Piece', 'short_name' => 'pc', 'type' => 'count'],
            ['name' => 'Kilogram', 'short_name' => 'kg', 'type' => 'weight'],
            ['name' => 'Gram', 'short_name' => 'g', 'type' => 'weight'],
            ['name' => 'Liter', 'short_name' => 'l', 'type' => 'volume'],
            ['name' => 'Milliliter', 'short_name' => 'ml', 'type' => 'volume'],
            ['name' => 'Dozen', 'short_name' => 'dz', 'type' => 'count'],
            ['name' => 'Meter', 'short_name' => 'm', 'type' => 'length'],
            ['name' => 'Centimeter', 'short_name' => 'cm', 'type' => 'length'],
        ]);
    }
}
