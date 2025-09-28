<?php

use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;
use Illuminate\Support\Facades\Route;

Route::get('/home', function () {
    return view('posts.index');
});

Route::resource('posts', PostController::class);
Route::resource('comment', CommentController::class);