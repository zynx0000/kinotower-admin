<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

abstract class ApiController extends Controller
{
    protected function notFound(string $message): JsonResponse
    {
        return response()->json(['message' => $message], 404);
    }

    protected function isoDate(\DateTimeInterface|string|null $date): ?string
    {
        if ($date === null) {
            return null;
        }

        return $date instanceof \DateTimeInterface
            ? \Illuminate\Support\Carbon::instance($date)->toISOString()
            : \Illuminate\Support\Carbon::parse($date)->toISOString();
    }
}
