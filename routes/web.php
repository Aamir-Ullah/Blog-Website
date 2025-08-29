<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\posts\PostController;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/posts/index', [PostController::class, 'index'])->name('posts.index');
Route::get('/posts/{post_id}', [PostController::class, 'single'])->name('posts.single');
