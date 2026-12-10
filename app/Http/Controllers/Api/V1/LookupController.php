<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Category;
use App\Models\Country;
use App\Models\Gender;
use Illuminate\Http\JsonResponse;

class LookupController extends ApiController
{
    public function categories(): JsonResponse
    {
        $categories = Category::query()
            ->with('parent:id,name')
            ->withCount('films')
            ->orderBy('name')
            ->get()
            ->map(fn (Category $category) => [
                'id' => $category->id,
                'name' => $category->name,
                'parentCategory' => $category->parent ? [
                    'id' => $category->parent->id,
                    'name' => $category->parent->name,
                ] : null,
                'filmCount' => (int) $category->films_count,
            ]);

        return response()->json(['categories' => $categories->values()]);
    }

    public function countries(): JsonResponse
    {
        $countries = Country::query()
            ->withCount('films')
            ->orderBy('name')
            ->get()
            ->map(fn (Country $country) => [
                'id' => $country->id,
                'name' => $country->name,
                'filmCount' => (int) $country->films_count,
            ]);

        return response()->json(['countries' => $countries->values()]);
    }

    public function genders(): JsonResponse
    {
        return response()->json([
            'genders' => Gender::query()
                ->orderBy('id')
                ->get(['id', 'name'])
                ->map(fn (Gender $gender) => ['id' => $gender->id, 'name' => $gender->name])
                ->values(),
        ]);
    }
}
