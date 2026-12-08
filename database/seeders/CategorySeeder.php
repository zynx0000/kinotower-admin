<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Боевик', 'Драма', 'Комедия', 'Триллер', 'Фантастика', 'Ужасы', 'Мелодрама', 'Приключения', 'Документальный', 'Анимация'] as $name) {
            Category::firstOrCreate(['name' => $name]);
        }
    }
}
