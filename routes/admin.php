<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CategoryFilmController;
use App\Http\Controllers\Admin\CountryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DatabaseController;
use App\Http\Controllers\Admin\FilmController;
use App\Http\Controllers\Admin\RatingFilmController;
use App\Http\Controllers\Admin\ReviewFilmController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest:admin')->get('/login', [AuthController::class, 'index'])->name('admin.login');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest:admin')->name('admin.login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:admin')->name('admin.logout');
Route::name('admin.')->middleware('auth:admin')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::get('database', [DatabaseController::class, 'index'])->name('database.index');
    Route::get('database/{table}', [DatabaseController::class, 'show'])->where('table', '[a-z_]+')->name('database.table');
    Route::resource('countries', CountryController::class)->except(['show']);
    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::resource('films', FilmController::class);
    Route::resource('films.categories', CategoryFilmController::class)->only(['index', 'create', 'store', 'destroy']);
    Route::get('users', [UserController::class, 'index'])->name('users.index');
    Route::delete('users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    Route::patch('users/{id}/restore', [UserController::class, 'restore'])->name('users.restore');
    Route::get('reviews', [ReviewFilmController::class, 'index'])->name('reviews.index');
    Route::get('films/{film}/reviews', [ReviewFilmController::class, 'index'])->name('films.reviews.index');
    Route::patch('reviews/{review}/approved', [ReviewFilmController::class, 'approved'])->name('reviews.approved');
    Route::delete('reviews/{review}', [ReviewFilmController::class, 'destroy'])->name('reviews.destroy');
    Route::get('ratings', [RatingFilmController::class, 'index'])->name('ratings.index');
    Route::get('films/{film}/ratings', [RatingFilmController::class, 'index'])->name('films.ratings.index');
    Route::delete('ratings/{rating}', [RatingFilmController::class, 'destroy'])->name('ratings.destroy');
});
