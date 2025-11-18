<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Country;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $countries = Country::all();
        $cities = City::all();

        // Create admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@virtualworld.com',
            'password' => Hash::make('password'),
            'country_id' => $countries->first()->id,
            'city_id' => $cities->first()->id,
            'is_admin' => true,
        ]);

        // Create test users
        for ($i = 1; $i <= 10; $i++) {
            User::create([
                'name' => 'Test User ' . $i,
                'email' => 'user' . $i . '@test.com',
                'password' => Hash::make('password'),
                'country_id' => $countries->random()->id,
                'city_id' => $cities->where('country_id', $countries->random()->id)->first()?->id,
            ]);
        }
    }
}
