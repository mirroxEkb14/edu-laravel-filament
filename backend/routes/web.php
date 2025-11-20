<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\MyArticleController;
use App\Http\Controllers\SearchController;

// Main page — Welcome view
Route::get('/', function () {
    return view('welcome');
});

// List of articles
Route::get('/articles', [ArticleController::class, 'index'])
    ->name('articles.index');

// View a single article
Route::get('/articles/{article}', [ArticleController::class, 'show'])
    ->name('articles.show');

Route::get('/author/{user}', [AuthorController::class, 'show'])
    ->name('author.show');

// Dashboard route
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Search route
Route::get('/search', SearchController::class)->name('search');

// Profile routes
Route::middleware('auth', 'verified')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // My Articles routes
    Route::get('/my-articles', [MyArticleController::class, 'index'])->name('my-articles.index');
    Route::get('/my-articles/create', [MyArticleController::class, 'create'])->name('my-articles.create');
    Route::post('/my-articles', [MyArticleController::class, 'store'])->name('my-articles.store');
    Route::get('/my-articles/{article}/edit', [MyArticleController::class, 'edit'])->name('my-articles.edit');
    Route::put('/my-articles/{article}', [MyArticleController::class, 'update'])->name('my-articles.update');
    Route::delete('/my-articles/{article}', [MyArticleController::class, 'destroy'])->name('my-articles.destroy');
});

require __DIR__.'/auth.php';
