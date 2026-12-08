<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DatabaseController extends Controller
{
    private const TABLES = [
        'genders', 'countries', 'categories', 'films', 'category_films',
        'users', 'reviews', 'ratings', 'admins',
    ];

    public function index()
    {
        $schema = [
            'genders' => ['Записи' => 'Справочник полов', 'Связи' => 'genders 1 → N users'],
            'countries' => ['Записи' => 'Страны производства', 'Связи' => 'countries 1 → N films'],
            'categories' => ['Записи' => 'Жанры; parent_id указывает на родительский жанр', 'Связи' => 'categories M ↔ N films через category_films'],
            'films' => ['Записи' => 'Карточки фильмов', 'Связи' => 'films N → 1 countries; films M ↔ N categories; films 1 → N reviews, ratings'],
            'category_films' => ['Записи' => 'Связующая таблица фильма и жанра', 'Связи' => 'category_films N → 1 films; category_films N → 1 categories'],
            'users' => ['Записи' => 'Пользователи сайта', 'Связи' => 'users N → 1 genders; users 1 → N reviews, ratings'],
            'reviews' => ['Записи' => 'Отзывы с флагом одобрения', 'Связи' => 'reviews N → 1 users; reviews N → 1 films'],
            'ratings' => ['Записи' => 'Оценки фильмов', 'Связи' => 'ratings N → 1 users; ratings N → 1 films'],
            'admins' => ['Записи' => 'Учётные записи администраторов', 'Связи' => 'Отдельный вход в админ-панель'],
        ];

        $tables = collect($schema)->map(function (array $description, string $name) {
            return [
                'name' => $name,
                'description' => $description['Записи'],
                'relations' => $description['Связи'],
                'count' => DB::table($name)->count(),
                'columns' => DB::getSchemaBuilder()->getColumnListing($name),
            ];
        })->values();

        return view('admin.database.index', [
            'tables' => $tables,
            'admin' => auth('admin')->user(),
            'database' => DB::connection()->getDatabaseName(),
        ]);
    }

    public function show(string $table)
    {
        abort_unless(in_array($table, self::TABLES, true) && Schema::hasTable($table), 404);

        $columns = Schema::getColumnListing($table);
        $rows = DB::table($table)->limit(100)->get($columns);

        return view('admin.database.table', [
            'admin' => auth('admin')->user(),
            'table' => $table,
            'columns' => $columns,
            'rows' => $rows,
            'total' => DB::table($table)->count(),
        ]);
    }
}
