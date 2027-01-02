<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('/books', BookController::class)->only(['index', 'show']);

Route::apiResource('/articles', ArticleController::class)->only(['index', 'show']);

Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('/books', BookController::class)->only(['store', 'update', 'destroy']);

    Route::apiResource('/articles', ArticleController::class)->only(['store', 'destroy', 'update']);

    Route::post('/logout', [AuthController::class, 'logout']);
});