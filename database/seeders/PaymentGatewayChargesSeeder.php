<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PaymentGatewayChargesSeeder extends Seeder
{
    public function run()
    {
        DB::table('payment_gateway_charges')->insert([
            'charge' => 5,
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
