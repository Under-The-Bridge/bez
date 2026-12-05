<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Models\Post;

Route::get('/', [PostController::class, 'index']);

Route::view('/sing_in', 'sing-in')->name('login');
Route::view('/sing_up', 'sing-up')->name('register');

Route::post('/sing_in', [AuthController::class, 'login']);
Route::post('/sing_up', [AuthController::class, 'register']);

Route::get('/profile', [PostController::class, 'profile']);
Route::get('/logout', [AuthController::class, 'logout']);
Route::delete('/posts/{post}', [PostController::class, 'destroy']);

