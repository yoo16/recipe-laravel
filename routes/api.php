<?php

use App\Http\Controllers\Api\AskController;
use App\Http\Controllers\Api\RecipeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// AI に質問する(Gemini)
Route::get('/ask', AskController::class);

// 公開レシピ(認証不要・読み取り専用)
Route::get('/recipes', [RecipeController::class, 'index']);
Route::get('/recipes/{recipe}', [RecipeController::class, 'show'])->whereNumber('recipe');


// Route::get('/recipes', function () {
//     $json = file_get_contents(base_path('database/data/recipes.json'));
//     $recipes = json_decode($json, true);

//     return response()->json($recipes);
// });

// Route::get('/recipes/{id}', function (int $id) {
//     $json = file_get_contents(base_path('database/data/recipes.json'));
//     $recipes = json_decode($json, true);

//     // collect() は配列を Laravel の Collection に変換するヘルパー。
//     // firstWhere('id', $id) は「id が $id と一致する最初の要素」を返す（なければ null）。
//     $recipe = collect($recipes)->firstWhere('id', $id);

//     if ($recipe === null) {
//         return response()->json(['message' => 'Recipe not found'], 404);
//     }

//     return response()->json($recipe);
// });