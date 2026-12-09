<?php

use App\Http\Controllers\RecipeController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('admin.recipes.index'))->name('home');

// 管理画面(当面は認証なし)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::post('/recipes/suggest', [RecipeController::class, 'suggest'])->name('recipes.suggest');
    Route::resource('recipes', RecipeController::class);
});
