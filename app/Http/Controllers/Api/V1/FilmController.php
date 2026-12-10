<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Film;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class FilmController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $validator = Validator::make($request->query(), [
            'page' => ['sometimes', 'integer', 'min:1'],
            'size' => ['sometimes', 'integer', 'min:1', 'max:100'],
            'sortBy' => ['sometimes', 'in:name,year,rating'],
            'sortDir' => ['sometimes', 'in:asc,desc'],
            'category' => ['sometimes', 'integer', 'min:1', 'exists:categories,id'],
            'country' => ['sometimes', 'integer', 'min:1', 'exists:countries,id'],
            'search' => ['sometimes', 'nullable', 'string', 'max:150'],
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => 'Invalid query parameters', 'errors' => $validator->errors()], 422);
        }

        $filters = $validator->validated();
        $sortBy = $filters['sortBy'] ?? 'name';
        $sortDir = $filters['sortDir'] ?? 'asc';
        $sortColumn = match ($sortBy) {
            'year' => 'year_of_issue',
            'rating' => 'ratings_avg_ball',
            default => 'name',
        };

        $films = Film::query()
            ->with(['country:id,name', 'categories:id,name'])
            ->withAvg('ratings', 'ball')
            ->withCount(['reviews' => fn ($query) => $query->where('is_approved', true)])
            ->when(isset($filters['category']), fn ($query) => $query->whereHas('categories', fn ($categories) => $categories->whereKey($filters['category'])))
            ->when(isset($filters['country']), fn ($query) => $query->where('country_id', $filters['country']))
            ->when(! empty($filters['search']), fn ($query) => $query->where('name', 'like', '%'.$filters['search'].'%'))
            ->orderBy($sortColumn, $sortDir)
            ->orderBy('id')
            ->paginate($filters['size'] ?? 10, ['*'], 'page', $filters['page'] ?? 1);

        return response()->json([
            'page' => $films->currentPage(),
            'size' => $films->count(),
            'total' => $films->total(),
            'films' => $films->getCollection()->map(fn (Film $film) => $this->filmData($film))->values(),
        ]);
    }

    public function show(int $filmId): JsonResponse
    {
        $film = Film::query()
            ->with(['country:id,name', 'categories:id,name'])
            ->withAvg('ratings', 'ball')
            ->withCount(['reviews' => fn ($query) => $query->where('is_approved', true)])
            ->find($filmId);

        if (! $film) {
            return $this->notFound('Film not found');
        }

        return response()->json($this->filmData($film));
    }

    private function filmData(Film $film): array
    {
        return [
            'id' => $film->id,
            'name' => $film->name,
            'duration' => $film->duration,
            'year_of_issue' => (int) $film->year_of_issue,
            'age' => $film->age,
            'link_img' => $film->link_img,
            'link_kinopoisk' => $film->link_kinopoisk,
            'link_video' => $film->link_video,
            'created_at' => $this->isoDate($film->created_at),
            'country' => [
                'id' => $film->country->id,
                'name' => $film->country->name,
            ],
            'categories' => $film->categories->map(fn ($category) => [
                'id' => $category->id,
                'name' => $category->name,
            ])->values(),
            'ratingAvg' => $film->ratings_avg_ball === null ? null : round((float) $film->ratings_avg_ball, 1),
            'reviewCount' => (int) $film->reviews_count,
        ];
    }
}
