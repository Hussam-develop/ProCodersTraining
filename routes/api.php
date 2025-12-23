<?php

use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\PostController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Category Routes

Route::apiResource('categories', CategoryController::class);

Route::get('categories-with-posts', [CategoryController::class, 'categoriesWithPosts']);

// Post Routes

Route::apiResource('posts', PostController::class);
