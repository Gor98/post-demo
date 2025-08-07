<?php

use App\Modules\Comment\Controllers\CommentController;
use Illuminate\Support\Facades\Route;


Route::post('', [CommentController::class, 'store'])->name('store')
    ->middleware('auth:sanctum');
Route::put('{comment}', [CommentController::class, 'update'])->name('update')
    ->middleware('auth:sanctum');
Route::delete('{comment}', [CommentController::class, 'remove'])->name('remove')
    ->middleware('auth:sanctum') ;
Route::get('user/{user}', [CommentController::class, 'userComments'])->name('userComments');
Route::get('post/{post}', [CommentController::class, 'postComments'])->name('postComments');

