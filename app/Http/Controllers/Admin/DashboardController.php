<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Film;
use App\Models\Review;
use App\Models\User;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('admin.dashboard', [
            'stats' => [
                ['label' => 'Фильмы', 'value' => Film::count(), 'icon' => '🎬'],
                ['label' => 'Категории', 'value' => Category::count(), 'icon' => '▤'],
                ['label' => 'Пользователи', 'value' => User::count(), 'icon' => '♙'],
                ['label' => 'Отзывы на модерации', 'value' => Review::where('is_approved', false)->count(), 'icon' => '✉'],
            ],
            'admin' => auth('admin')->user(),
        ]);
    }
}
