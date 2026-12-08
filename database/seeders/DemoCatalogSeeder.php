<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Country;
use App\Models\Film;
use App\Models\Gender;
use App\Models\Rating;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $films = [
            ['Начало', 'США', 148, 2010, 12, ['Фантастика', 'Триллер', 'Боевик']],
            ['Интерстеллар', 'США', 169, 2014, 12, ['Фантастика', 'Драма', 'Приключения']],
            ['Матрица', 'США', 136, 1999, 16, ['Фантастика', 'Боевик', 'Триллер']],
            ['Паразиты', 'Южная Корея', 132, 2019, 18, ['Триллер', 'Драма', 'Комедия']],
            ['Унесённые призраками', 'Япония', 125, 2001, 6, ['Анимация', 'Приключения', 'Фантастика']],
            ['1+1', 'Франция', 112, 2011, 16, ['Драма', 'Комедия']],
            ['Крёстный отец', 'США', 175, 1972, 18, ['Драма', 'Триллер']],
            ['Побег из Шоушенка', 'США', 142, 1994, 16, ['Драма', 'Триллер']],
            ['Дюна', 'США', 155, 2021, 12, ['Фантастика', 'Приключения', 'Боевик']],
            ['Операция «Ы»', 'Россия', 95, 1965, 6, ['Комедия']],
            ['Леон', 'Франция', 110, 1994, 18, ['Боевик', 'Триллер', 'Драма']],
            ['Твоё имя', 'Япония', 106, 2016, 12, ['Анимация', 'Мелодрама', 'Фантастика']],
        ];

        $createdFilms = [];
        foreach ($films as [$name, $country, $duration, $year, $age, $genres]) {
            $film = Film::withTrashed()->firstOrCreate(
                ['name' => $name],
                [
                    'country_id' => Country::firstOrCreate(['name' => $country])->id,
                    'duration' => $duration,
                    'year_of_issue' => $year,
                    'age' => $age,
                    'link_video' => 'https://www.youtube.com/results?search_query=' . urlencode($name . ' трейлер'),
                ],
            );

            if ($film->trashed()) {
                $film->restore();
            }

            $film->categories()->syncWithoutDetaching(
                Category::whereIn('name', $genres)->pluck('id'),
            );
            $createdFilms[$name] = $film;
        }

        $genderId = Gender::query()->value('id');
        $viewers = [
            ['Айгерим Садыкова', 'aigerim.demo@kinotower.local'],
            ['Мирас Нурланов', 'miras.demo@kinotower.local'],
            ['Алина Серова', 'alina.demo@kinotower.local'],
            ['Тимур Ахметов', 'timur.demo@kinotower.local'],
            ['Дана Ким', 'dana.demo@kinotower.local'],
        ];

        $users = [];
        foreach ($viewers as [$fio, $email]) {
            $users[] = User::firstOrCreate(
                ['email' => $email],
                ['fio' => $fio, 'gender_id' => $genderId, 'password' => Hash::make('DemoViewer123!')],
            );
        }

        $sampleFeedback = [
            'Начало' => ['Сюжет держит в напряжении до самого финала. Хочется пересмотреть и заметить детали.', [9, 8, 10]],
            'Интерстеллар' => ['Очень сильная история о семье и космосе. Музыка и масштаб впечатляют.', [10, 9, 9]],
            'Матрица' => ['Классика, которая до сих пор выглядит свежо. Отличный темп и идеи.', [9, 8, 9]],
            'Паразиты' => ['Неожиданный сюжет и точные детали. После просмотра есть о чём поговорить.', [9, 10, 8]],
            'Унесённые призраками' => ['Красивый и волшебный мир, к которому приятно возвращаться.', [10, 9, 10]],
            '1+1' => ['Тёплый фильм с юмором и отличной игрой актёров.', [9, 8, 9]],
            'Крёстный отец' => ['Медленное, уверенное кино с запоминающимися персонажами.', [10, 9, 10]],
            'Побег из Шоушенка' => ['Сильная история надежды. Один из любимых фильмов.', [10, 10, 9]],
            'Дюна' => ['Визуально впечатляет, особенно на большом экране.', [8, 9, 8]],
            'Операция «Ы»' => ['Добрая комедия, которую можно пересматривать всей семьёй.', [9, 8, 9]],
            'Леон' => ['Напряжённая история и очень выразительные главные герои.', [9, 9, 8]],
            'Твоё имя' => ['Необычная романтическая история с красивой анимацией.', [9, 10, 9]],
        ];

        foreach ($sampleFeedback as $filmName => [$message, $scores]) {
            $film = $createdFilms[$filmName];
            foreach ($scores as $index => $score) {
                $user = $users[$index];
                Review::firstOrCreate(
                    ['film_id' => $film->id, 'user_id' => $user->id],
                    ['message' => $message, 'is_approved' => true],
                );
                Rating::updateOrCreate(
                    ['film_id' => $film->id, 'user_id' => $user->id],
                    ['ball' => $score],
                );
            }
        }
    }
}
