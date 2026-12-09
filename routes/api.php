<?php

// use App\Http\Controllers\Controller;

use App\Http\Controllers\CommentsController;
use App\Http\Controllers\PostsController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/post', [PostsController::class, 'store']);
Route::get('/posts', [PostsController::class, 'index']);
Route::patch('/post/{id}', [PostsController::class, 'update']);
Route::delete('/posted/{id}', [PostsController::class, 'destroy']);

Route::post('/post-comment', [CommentsController::class, 'store']);
Route::get('/posts-cmt', [CommentsController::class, 'index']);
Route::post('/register', [UserController::class, 'register']);
Route::post('/login', [UserController::class, 'login']);
Route::post('logout', [UserController::class, 'logout'])->middleware('auth:sanctum');
