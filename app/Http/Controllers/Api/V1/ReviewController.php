<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Film;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReviewController extends ApiController
{
    public function filmIndex(int $filmId): JsonResponse
    {
        if (! Film::query()->whereKey($filmId)->exists()) {
            return $this->notFound('Film not found');
        }

        $reviews = Review::query()
            ->where('film_id', $filmId)
            ->where('is_approved', true)
            ->with('user:id,fio')
            ->orderByDesc('created_at')
            ->get()
            ->map(fn (Review $review) => [
                'user' => ['id' => $review->user->id, 'fio' => $review->user->fio],
                'message' => $review->message,
                'created_at' => $this->isoDate($review->created_at),
            ]);

        return response()->json(['reviews' => $reviews->values()]);
    }

    public function store(Request $request, int $userId): JsonResponse
    {
        if ($response = $this->ensureOwnAccount($request, $userId)) {
            return $response;
        }

        $data = $request->validate([
            'film_id' => ['required', 'integer', Rule::exists('films', 'id')->whereNull('deleted_at')],
            'message' => ['required', 'string', 'min:4', 'max:1024'],
        ]);

        $film = Film::query()->find($data['film_id']);
        $review = Review::create([
            'film_id' => $film->id,
            'user_id' => $userId,
            'message' => $data['message'],
            'is_approved' => false,
        ]);

        return response()->json([
            'id' => $review->id,
            'film' => ['id' => $film->id, 'name' => $film->name],
            'message' => $review->message,
            'is_approved' => $review->is_approved,
            'created_at' => $this->isoDate($review->created_at),
        ], 201);
    }

    public function userIndex(Request $request, int $userId): JsonResponse
    {
        if ($response = $this->ensureOwnAccount($request, $userId)) {
            return $response;
        }

        if (! User::query()->whereKey($userId)->exists()) {
            return $this->notFound('User not found');
        }

        $reviews = Review::query()
            ->where('user_id', $userId)
            ->with('film:id,name')
            ->orderByDesc('created_at')
            ->get()
            ->map(fn (Review $review) => [
                'id' => $review->id,
                'film' => ['id' => $review->film->id, 'name' => $review->film->name],
                'message' => $review->message,
                'is_approved' => $review->is_approved,
                'created_at' => $this->isoDate($review->created_at),
            ]);

        return response()->json(['reviews' => $reviews->values()]);
    }

    public function destroy(Request $request, int $userId, int $reviewId): JsonResponse
    {
        if ($response = $this->ensureOwnAccount($request, $userId)) {
            return $response;
        }

        $review = Review::query()->where('user_id', $userId)->find($reviewId);
        if (! $review) {
            return $this->notFound('Review not found');
        }

        $review->delete();

        return response()->json(null, 204);
    }

    private function ensureOwnAccount(Request $request, int $userId): ?JsonResponse
    {
        return (int) $request->user()->getAuthIdentifier() === $userId
            ? null
            : $this->notFound('User not found');
    }
}
