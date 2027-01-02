<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\BookController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('/books', BookController::class)->only(['index', 'show', 'store', 'destroy', 'update']);

Route::apiResource('/articles', ArticleController::class)->only(['index', 'show', 'store', 'destroy', 'update']);