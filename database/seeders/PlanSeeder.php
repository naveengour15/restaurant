<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PlanSeeder extends Seeder
{
    public function run()
    {
        DB::table('cr_plans')->insert([
            [
                'id' => 1,
                'plan_name' => 'Starter',
                'plan_for' => 'menu',
                'monthly_plan_price' => 417.00,
                'monthly_offer_price' => 417.00,
                'quarterly_plan_price' => 834.00,
                'quarterly_offer_price' => 834.00,
                'annually_plan_price' => 2919.00,
                'annually_offer_price' => 2919.00,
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
                'plan_name' => 'Pro',
                'plan_for' => 'pos-normal',
                'monthly_plan_price' => 999.00,
                'monthly_offer_price' => 999.00,
                'quarterly_plan_price' => 1998.00,
                'quarterly_offer_price' => 1998.00,
                'annually_plan_price' => 6993.00,
                'annually_offer_price' => 6993.00,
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
                'plan_name' => 'Premium',
                'plan_for' => 'pos',
                'monthly_plan_price' => 1499.00,
                'monthly_offer_price' => 1499.00,
                'quarterly_plan_price' => 2998.00,
                'quarterly_offer_price' => 2998.00,
                'annually_plan_price' => 10493.00,
                'annually_offer_price' => 10493.00,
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