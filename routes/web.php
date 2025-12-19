<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PostController::class, 'index'])->name('posts.index');
Route::get('/posts/load-more', [PostController::class, 'loadMore'])->name(
    'posts.load-more',
);
Route::get('/posts/{post:slug}', [PostController::class, 'show'])->name(
    'posts.show',
);
Route::get('/posts', [PostController::class, 'search'])->name('posts.search');
Route::get('/categories/{category:slug}', [App\Http\Controllers\PostController::class, 'byCategory'])->name('posts.by_category');
Route::get('/tags/{tag:slug}', [App\Http\Controllers\PostController::class, 'byTag'])->name('posts.by_tag');
