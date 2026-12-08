<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Country;
use App\Models\Film;
use Illuminate\Http\Request;

class FilmController extends Controller
{
    public function index(Request $request)
    {
        $films = Film::with('country')->withCount('categories')->when($request->filled('country_id'), fn ($q) => $q->where('country_id', $request->country_id))->when($request->filled('category_id'), fn ($q) => $q->whereHas('categories', fn ($c) => $c->where('categories.id', $request->category_id)))->orderByDesc('created_at')->paginate(10)->withQueryString();

        return view('admin.films.index', ['films' => $films, 'countries' => Country::orderBy('name')->get(), 'categories' => Category::orderBy('name')->get()]);
    }

    public function create()
    {
        return view('admin.films.form', ['film' => new Film, 'countries' => Country::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $film = Film::create($this->validated($request));

        return redirect()->route('admin.films.show', $film)->with('success', 'Фильм добавлен.');
    }

    public function show(Film $film)
    {
        $film->load(['country', 'categories', 'reviews.user', 'ratings.user']);

        return view('admin.films.show', compact('film'));
    }

    public function edit(Film $film)
    {
        return view('admin.films.form', ['film' => $film, 'countries' => Country::orderBy('name')->get()]);
    }

    public function update(Request $request, Film $film)
    {
        $film->update($this->validated($request));

        return redirect()->route('admin.films.show', $film)->with('success', 'Данные фильма обновлены.');
    }

    public function destroy(Film $film)
    {
        $film->delete();

        return redirect()->route('admin.films.index')->with('success', 'Фильм перемещён в удалённые.');
    }

    private function validated(Request $request): array
    {
        return $request->validate(['name' => ['required', 'string', 'max:150'], 'country_id' => ['required', 'exists:countries,id'], 'duration' => ['required', 'integer', 'min:1', 'max:65535'], 'year_of_issue' => ['required', 'integer', 'between:1888,2155'], 'age' => ['required', 'integer', 'min:0', 'max:255'], 'link_img' => ['nullable', 'url', 'max:255'], 'link_kinopoisk' => ['nullable', 'url', 'max:255'], 'link_video' => ['required', 'string', 'max:255']]);
    }
}
