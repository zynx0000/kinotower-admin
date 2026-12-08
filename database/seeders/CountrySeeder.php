<?php

namespace Database\Seeders;

use App\Models\Country;
use Illuminate\Database\Seeder;

class CountrySeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Казахстан', 'Россия', 'США', 'Великобритания', 'Франция', 'Италия', 'Япония', 'Южная Корея', 'Китай', 'Индия'] as $name) {
            Country::firstOrCreate(['name' => $name]);
        }
    }
}
