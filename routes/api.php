<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\FilmController;
use App\Http\Controllers\Api\V1\LookupController;
use App\Http\Controllers\Api\V1\RatingController;
use App\Http\Controllers\Api\V1\ReviewController;
use App\Http\Controllers\Api\V1\UserController;
use App\Http\Middleware\ForceJsonResponse;
use Illuminate\Support\Facades\Route;

Route::middleware(ForceJsonResponse::class)->prefix('v1')->group(function () {
    Route::get('films', [FilmController::class, 'index'])->name('api.v1.films.index');
    Route::get('films/{filmId}', [FilmController::class, 'show'])->whereNumber('filmId')->name('api.v1.films.show');
    Route::get('films/{filmId}/reviews', [ReviewController::class, 'filmIndex'])->whereNumber('filmId')->name('api.v1.films.reviews.index');

    Route::get('categories', [LookupController::class, 'categories'])->name('api.v1.categories.index');
    Route::get('countries', [LookupController::class, 'countries'])->name('api.v1.countries.index');
    Route::get('genders', [LookupController::class, 'genders'])->name('api.v1.genders.index');

    Route::post('auth/signup', [AuthController::class, 'signup'])->name('api.v1.auth.signup');
    Route::post('auth/signin', [AuthController::class, 'signin'])->name('api.v1.auth.signin');

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('auth/signout', [AuthController::class, 'signout'])->name('api.v1.auth.signout');
        Route::get('users/{userId}', [UserController::class, 'show'])->whereNumber('userId')->name('api.v1.users.show');
        Route::put('users/{userId}', [UserController::class, 'update'])->whereNumber('userId')->name('api.v1.users.update');
        Route::delete('users/{userId}', [UserController::class, 'destroy'])->whereNumber('userId')->name('api.v1.users.destroy');

        Route::post('users/{userId}/reviews', [ReviewController::class, 'store'])->whereNumber('userId')->name('api.v1.users.reviews.store');
        Route::get('users/{userId}/reviews', [ReviewController::class, 'userIndex'])->whereNumber('userId')->name('api.v1.users.reviews.index');
        Route::delete('users/{userId}/reviews/{reviewId}', [ReviewController::class, 'destroy'])->whereNumber(['userId', 'reviewId'])->name('api.v1.users.reviews.destroy');

        Route::post('users/{userId}/ratings', [RatingController::class, 'store'])->whereNumber('userId')->name('api.v1.users.ratings.store');
        Route::get('users/{userId}/ratings', [RatingController::class, 'index'])->whereNumber('userId')->name('api.v1.users.ratings.index');
        Route::delete('users/{userId}/ratings/{ratingId}', [RatingController::class, 'destroy'])->whereNumber(['userId', 'ratingId'])->name('api.v1.users.ratings.destroy');
    });
});
