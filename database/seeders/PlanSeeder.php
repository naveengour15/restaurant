<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('cr_plans')->insert([
            [
                'id' => 1,
                'plan_name' => 'Basic',
                'plan_for' => 'menu',
                'monthly_plan_price' => 584.00,
                'monthly_offer_price' => 416.00,
                'quarterly_plan_price' => 1752.00,
                'quarterly_offer_price' => 1251.00,
                'annually_plan_price' => 3500.00,
                'annually_offer_price' => 2500.00,
                'sms' => 0,
                'email' => 0,
                'whatsapp' => 0,
                'plan_services' => null,
                'created_at' => now(),
                'updated_at' => null,
                'deleted_at' => null,
            ],
            [
                'id' => 2,
                'plan_name' => 'Advance',
                'plan_for' => 'pos-normal',
                'monthly_plan_price' => 917.00,
                'monthly_offer_price' => 750.00,
                'quarterly_plan_price' => 2751.00,
                'quarterly_offer_price' => 2250.00,
                'annually_plan_price' => 5500.00,
                'annually_offer_price' => 4500.00,
                'sms' => 0,
                'email' => 0,
                'whatsapp' => 0,
                'plan_services' => null,
                'created_at' => now(),
                'updated_at' => null,
                'deleted_at' => null,
            ],
            [
                'id' => 3,
                'plan_name' => 'Super',
                'plan_for' => 'pos',
                'monthly_plan_price' => 1334.00,
                'monthly_offer_price' => 1167.00,
                'quarterly_plan_price' => 4002.00,
                'quarterly_offer_price' => 3501.00,
                'annually_plan_price' => 8000.00,
                'annually_offer_price' => 7000.00,
                'sms' => 0,
                'email' => 0,
                'whatsapp' => 0,
                'plan_services' => null,
                'created_at' => now(),
                'updated_at' => null,
                'deleted_at' => null,
            ],
        ]);
    }
}
