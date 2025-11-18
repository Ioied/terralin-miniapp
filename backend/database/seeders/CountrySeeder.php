<?php

namespace Database\Seeders;

use App\Models\Country;
use Illuminate\Database\Seeder;

class CountrySeeder extends Seeder
{
    public function run(): void
    {
        $countries = [
            ['name' => 'Aetheria', 'code' => 'AET', 'description' => 'A peaceful nation known for its technological advances'],
            ['name' => 'Veridia', 'code' => 'VER', 'description' => 'A green country focused on environmental sustainability'],
            ['name' => 'Nexus', 'code' => 'NEX', 'description' => 'A bustling economic hub and cultural center'],
            ['name' => 'Terra Nova', 'code' => 'TNO', 'description' => 'A newly established nation with growing influence'],
            ['name' => 'Aurora', 'code' => 'AUR', 'description' => 'A northern country known for its innovation'],
        ];

        foreach ($countries as $country) {
            Country::create($country);
        }
    }
}
