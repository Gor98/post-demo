<?php

use App\Modules\Post\Controllers\PostController;
use Illuminate\Support\Facades\Route;


Route::post('', [PostController::class, 'store'])->name('store')
    ->middleware('auth:sanctum');
Route::delete('{post}', [PostController::class, 'remove'])->name('remove')
    ->middleware('auth:sanctum');
Route::put('{post}', [PostController::class, 'update'])->name('update')
    ->middleware('auth:sanctum');
Route::get('user/{user}', [PostController::class, 'userPosts'])->name('userPosts');
Route::get('', [PostController::class, 'all'])->name('all');
Route::get('{post}', [PostController::class, 'show'])->name('show');
