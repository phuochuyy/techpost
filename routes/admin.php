<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CommentController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|
| Routes for admin panel with role and permission checks
|
*/

Route::middleware(['auth', 'verified', 'permission:access admin panel'])->prefix('admin')->name('admin.')->group(function () {
    // Admin Dashboard
    Route::get('/', DashboardController::class)->name('dashboard');

    // Article Management
    // Registered before the show route so that "create" is not matched as a parameter.
    Route::middleware('permission:create articles')->group(function () {
        Route::get('/articles/create', [ArticleController::class, 'create'])->name('articles.create');
        Route::post('/articles', [ArticleController::class, 'store'])->name('articles.store');
    });

    Route::middleware('permission:view articles')->group(function () {
        Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');
        Route::get('/articles/{article}', [ArticleController::class, 'show'])->name('articles.show');
    });

    Route::middleware('permission:edit articles')->group(function () {
        Route::get('/articles/{article}/edit', [ArticleController::class, 'edit'])->name('articles.edit');
        Route::put('/articles/{article}', [ArticleController::class, 'update'])->name('articles.update');
    });

    Route::middleware('permission:delete articles')->group(function () {
        Route::delete('/articles/{article}', [ArticleController::class, 'destroy'])->name('articles.destroy');
    });

    Route::middleware('permission:publish articles')->group(function () {
        Route::post('/articles/{article}/publish', [ArticleController::class, 'publish'])->name('articles.publish');
        Route::post('/articles/{article}/unpublish', [ArticleController::class, 'unpublish'])->name('articles.unpublish');
    });

    // Category Management
    // Registered before the show route so that "create" is not matched as a parameter.
    Route::middleware('permission:create categories')->group(function () {
        Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
        Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    });

    Route::middleware('permission:view categories')->group(function () {
        Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
        Route::get('/categories/{category}', [CategoryController::class, 'show'])->name('categories.show');
    });

    Route::middleware('permission:edit categories')->group(function () {
        Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
        Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
    });

    Route::middleware('permission:delete categories')->group(function () {
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');
    });

    // Comment Management
    Route::middleware('permission:view comments')->group(function () {
        Route::get('/comments', [CommentController::class, 'index'])->name('comments.index');
    });

    Route::middleware('permission:approve comments')->group(function () {
        Route::post('/comments/{comment}/approve', [CommentController::class, 'approve'])->name('comments.approve');
    });

    Route::middleware('permission:reject comments')->group(function () {
        Route::post('/comments/{comment}/reject', [CommentController::class, 'reject'])->name('comments.reject');
    });

    Route::middleware('permission:delete comments')->group(function () {
        Route::delete('/comments/{comment}', [CommentController::class, 'adminDestroy'])->name('comments.destroy');
    });
});
