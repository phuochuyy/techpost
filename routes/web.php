<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SearchController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::view('/about', 'public.about')->name('about');

// Search route
Route::get('/search', [SearchController::class, 'index'])->name('search');

// Public article routes
Route::get('/articles/{slug}', [ArticleController::class, 'showPublic'])->name('articles.show');

// Public category routes
Route::get('/categories', [CategoryController::class, 'indexPublic'])->name('categories.index');
Route::get('/categories/{slug}', [CategoryController::class, 'showPublic'])->name('categories.show');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', function () {
        return view('dashboard.index');
    })->name('dashboard');

    // Comment routes
    Route::post('/articles/{article}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::patch('/articles/{article}/comments/{comment}', [CommentController::class, 'update'])->name('comments.update');
    Route::delete('/articles/{article}/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
});

require __DIR__.'/settings.php';
require __DIR__.'/admin.php';
