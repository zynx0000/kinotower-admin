<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Film;
use App\Models\Review;

class ReviewFilmController extends Controller
{
    public function index(?Film $film = null)
    {
        $reviews = Review::with(['film', 'user'])->when($film, fn ($q) => $q->where('film_id', $film->id))->orderByDesc('created_at')->paginate(15);

        return view('admin.reviews.index', ['reviews' => $reviews, 'film' => $film]);
    }

    public function approved(Review $review)
    {
        $review->update(['is_approved' => true]);

        return back()->with('success', 'Отзыв одобрен.');
    }

    public function destroy(Review $review)
    {
        $review->delete();

        return back()->with('success', 'Отзыв удалён.');
    }
}
