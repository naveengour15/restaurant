<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AddonPlansSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('addon_plans')->insert([
            [
                'name' => 'Festival Creative Pack - 2000 Monthly',
                'price' => 2000,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Additional Social Media Creatives 200 Per Creative',
                'price' => 200,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Extra Website Pages 4000 One Page',
                'price' => 4000,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Premium Templates 3200 One Time',
                'price' => 3200,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Social Media Management 3000 Monthly',
                'price' => 3000,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Local SEO Support 1200 per month',
                'price' => 1200,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Whatsapp API Set Up cost - 1500',
                'price' => 1500,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Payment Gateway Set Up 8000 One time',
                'price' => 8000,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
}
