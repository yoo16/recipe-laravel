<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PublicRecipeResource;
use App\Models\Recipe;
use Illuminate\Http\Request;

class PublicRecipeController extends Controller
{
    /** 公開レシピ一覧。ページ分割せず全件返す(絞り込みは React 側で全体に対して行う)。 */
    public function index()
    {
        return PublicRecipeResource::collection(Recipe::published()->latest()->get());
    }

    public function show(Request $request, int $recipe)
    {
        return new PublicRecipeResource(Recipe::published()->findOrFail($recipe));
    }
}
