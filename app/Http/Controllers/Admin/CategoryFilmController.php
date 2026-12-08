<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Film;
use Illuminate\Http\Request;

class CategoryFilmController extends Controller
{
    public function index(Film $film)
    {
        $film->load('categories');

        return view('admin.films.categories', compact('film'));
    }

    public function create(Film $film)
    {
        return view('admin.films.category-form', ['film' => $film, 'categories' => Category::whereNotIn('id', $film->categories()->pluck('categories.id'))->orderBy('name')->get()]);
    }

    public function store(Request $request, Film $film)
    {
        $data = $request->validate(['category_id' => ['required', 'exists:categories,id']]);
        $film->categories()->syncWithoutDetaching([$data['category_id']]);

        return redirect()->route('admin.films.categories.index', $film)->with('success', 'Жанр привязан к фильму.');
    }

    public function destroy(Film $film, Category $category)
    {
        $film->categories()->detach($category->id);

        return back()->with('success', 'Жанр удалён у фильма.');
    }
}
