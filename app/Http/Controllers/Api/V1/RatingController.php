<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Film;
use App\Models\Rating;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RatingController extends ApiController
{
    public function store(Request $request, int $userId): JsonResponse
    {
        if ($response = $this->ensureOwnAccount($request, $userId)) {
            return $response;
        }

        $data = $request->validate([
            'film_id' => ['required', 'integer', Rule::exists('films', 'id')->whereNull('deleted_at')],
            'ball' => ['required', 'integer', 'between:1,5'],
        ]);

        $film = Film::query()->find($data['film_id']);
        $existingRating = Rating::query()
            ->where('film_id', $film->id)
            ->where('user_id', $userId)
            ->exists();

        if ($existingRating) {
            return response()->json([
                'status' => 'invalid',
                'message' => 'Score exist',
            ], 401);
        }

        $rating = Rating::create([
            'film_id' => $film->id,
            'user_id' => $userId,
            'ball' => $data['ball'],
        ]);

        return response()->json($this->ratingData($rating, $film), 201);
    }

    public function index(Request $request, int $userId): JsonResponse
    {
        if ($response = $this->ensureOwnAccount($request, $userId)) {
            return $response;
        }

        if (! User::query()->whereKey($userId)->exists()) {
            return $this->notFound('User not found');
        }

        $ratings = Rating::query()
            ->where('user_id', $userId)
            ->with('film:id,name')
            ->orderByDesc('created_at')
            ->get()
            ->map(fn (Rating $rating) => $this->ratingData($rating, $rating->film));

        return response()->json(['ratings' => $ratings->values()]);
    }

    public function destroy(Request $request, int $userId, int $ratingId): JsonResponse
    {
        if ($response = $this->ensureOwnAccount($request, $userId)) {
            return $response;
        }

        $rating = Rating::query()->where('user_id', $userId)->find($ratingId);
        if (! $rating) {
            return $this->notFound('Rating not found');
        }

        $rating->delete();

        return response()->json(null, 204);
    }

    private function ratingData(Rating $rating, Film $film): array
    {
        return [
            'id' => $rating->id,
            'film' => ['id' => $film->id, 'name' => $film->name],
            'score' => $rating->ball,
            'created_at' => $this->isoDate($rating->created_at),
        ];
    }

    private function ensureOwnAccount(Request $request, int $userId): ?JsonResponse
    {
        return (int) $request->user()->getAuthIdentifier() === $userId
            ? null
            : $this->notFound('User not found');
    }
}
