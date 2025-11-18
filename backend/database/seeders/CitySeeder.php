<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Country;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $countries = Country::all();

        foreach ($countries as $country) {
            $cities = [
                ['name' => $country->name . ' Capital', 'description' => 'The capital city of ' . $country->name],
                ['name' => $country->name . ' Port', 'description' => 'A major port city'],
                ['name' => $country->name . ' Valley', 'description' => 'A city in the valley region'],
            ];

            foreach ($cities as $city) {
                City::create([
                    'name' => $city['name'],
                    'country_id' => $country->id,
                    'description' => $city['description'],
                ]);
            }
        }
    }
}
