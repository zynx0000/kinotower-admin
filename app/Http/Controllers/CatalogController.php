<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Film;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $films = Film::with(['country', 'categories'])
            ->withAvg('ratings', 'ball')
            ->withCount('reviews')
            ->when($request->filled('category'), fn ($query) => $query->whereHas('categories', fn ($category) => $category->where('categories.id', $request->integer('category'))))
            ->orderByDesc('year_of_issue')
            ->paginate(12)
            ->withQueryString();

        return view('catalog.index', [
            'films' => $films,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function show(Film $film)
    {
        $film->load(['country', 'categories']);
        $film->loadAvg('ratings', 'ball');

        $reviews = $film->reviews()
            ->where('is_approved', true)
            ->with('user:id,fio')
            ->latest()
            ->get();

        return view('catalog.show', compact('film', 'reviews'));
    }
}
