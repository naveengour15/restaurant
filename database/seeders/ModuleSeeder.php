<?php

namespace Database\Seeders; // ✅ IMPORTANT

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ModuleSeeder extends Seeder
{
    public function run(): void
    {
        $modules = [
            // 'Dashboard',
            // 'POS',
            // 'Orders',
            // 'Kitchens',
            // 'Reservation',
            // 'Categories',
            // 'Items',
            // 'Addons',
            // 'Coupons',
            // 'Tables',
            // 'Customers',
            // 'Invoices',
            // 'Payments',
            // 'Staffs',
            // 'Reports',
            // 'Store Settings',
            // 'Tax',
            // 'Print',
            // 'Payment Types',
            // 'Delivery',
            // 'Notifications',
            'Banner',
            'Home Banner',
            'Floors',
            'Inventory',
        ];

        foreach ($modules as $module) {
            DB::table('modules')->insert([
                'pannel' => 'Admin',
                'name' => $module,
                'slug' => Str::slug($module),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}