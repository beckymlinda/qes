<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CountriesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $countries = config('countries');
        $nationalities = config('nationalities');

        foreach ($countries as $index => $country) {
            \App\Models\Country::create([
                'name' => $country,
                'nationality' => $nationalities[$index] ?? $country,
            ]);
        }
    }
}
