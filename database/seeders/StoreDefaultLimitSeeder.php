<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class StoreDefaultLimitSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('store_default_limit')->insert([
            'mail_limit'              => 20,
            'sms_limit'               => 0,
            'whatsapp_limit'          => 0,
            'payment_gateway_charge'  => 5,
            'created_at'              => Carbon::now(),
            'updated_at'              => Carbon::now(),
        ]);
    }
}
