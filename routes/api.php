<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CategoryController;
use App\Http\Controllers\Api\V1\PostController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');





// public routes

Route::prefix('v1')->group(function () {

    Route::post('login', [AuthController::class, 'login']);
    //category routes (index,show, category with posts)
    Route::get('categories', [CategoryController::class, 'index']);
    Route::get('categories/{category}', [CategoryController::class, 'show']);
    Route::get('categories-with-posts', [CategoryController::class, 'categoriesWithPosts']);

    //posts routes (index,show)
    Route::get('posts', [PostController::class, 'index']);
    Route::get('posts/{post}', [PostController::class, 'show']);

    Route::middleware('auth:sanctum')->group(function () {

        Route::apiResource('posts', PostController::class)->except(['index', 'show']); //post routes (store, update, delete)

        Route::apiResource('categories', CategoryController::class)->except(['index', 'show']); //category routes (store, update, delete)

    });
});
