<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\NewsController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/news', [NewsController::class, 'store']);
    Route::post('/categories', [CategoryController::class, 'store']);
});

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

Route::get('/authors', [AuthorController::class, 'getAuthors']);
Route::get('/authors/{id}', [AuthorController::class, 'getAuthor']);
Route::get('/authors/{id}/news', [NewsController::class, 'getNewsByAuthor']);


Route::get('/categories', [CategoryController::class, 'getCategories']);
Route::get('/categories/{id}/news', [NewsController::class, 'getNewsByCategory']);
Route::get('/categories/{id}/news-with-children', [NewsController::class, 'getNewsByCategories']);


Route::get('/news/{id}', [NewsController::class, 'getNewsById']);
Route::get('/news/search', [NewsController::class, 'searchByTitle']);
