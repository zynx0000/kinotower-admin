<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Film;
use App\Models\Rating;

class RatingFilmController extends Controller
{
    public function index(?Film $film = null)
    {
        $ratings = Rating::with(['film', 'user'])->when($film, fn ($q) => $q->where('film_id', $film->id))->orderByDesc('created_at')->paginate(15);

        return view('admin.ratings.index', ['ratings' => $ratings, 'film' => $film]);
    }

    public function destroy(Rating $rating)
    {
        $rating->delete();

        return back()->with('success', 'Оценка удалена.');
    }
}
