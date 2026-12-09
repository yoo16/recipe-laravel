<?php

use App\Http\Controllers\Api\PublicRecipeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// 公開レシピ(認証不要・読み取り専用)
Route::get('/public/recipes', [PublicRecipeController::class, 'index']);
Route::get('/public/recipes/{recipe}', [PublicRecipeController::class, 'show'])->whereNumber('recipe');
