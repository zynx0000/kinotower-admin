<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\FilmFeedbackController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/admin/login');
Route::get('/films', [CatalogController::class, 'index'])->name('films.index');
Route::get('/films/{film}', [CatalogController::class, 'show'])->name('films.show');
Route::post('/films/{film}/reviews', [FilmFeedbackController::class, 'review'])->middleware('throttle:5,1')->name('films.reviews.store');
Route::post('/films/{film}/ratings', [FilmFeedbackController::class, 'rating'])->middleware('throttle:10,1')->name('films.ratings.store');
Route::get('/login', [AuthController::class, 'index'])->name('admin.login');
Route::post('/login', [AuthController::class, 'login'])->name('admin.login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');
