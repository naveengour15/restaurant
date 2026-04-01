<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Admin;
use App\Models\City;
use App\Models\Country;
use App\Models\State;
use App\Models\Unit;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Database\Factories\CountryDataProvider;
use Database\Factories\StateDataProvider;
use Database\Factories\CityDataProvider;
class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        Country::insertOrIgnore(CountryDataProvider::data());
        State::insertOrIgnore(StateDataProvider::data());

        $cityData = CityDataProvider::data();

        // Chunk the city data and insert in batches
        $chunkSize = 1000; // Adjust this value as needed
        foreach (array_chunk($cityData, $chunkSize) as $chunkCities) {
            City::insertOrIgnore($chunkCities);
        }

        User::query()->firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
                'remember_token' => Str::random(10),
            ]
        );

        Admin::query()->firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Admin User',
                'username' => uniqid('admin_'),
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
                'remember_token' => Str::random(10),
            ]
        );

        {
            $this->call(UnitSeeder::class);
        }

    
    }
}
