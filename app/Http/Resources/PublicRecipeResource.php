<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

/** 公開サイト(React)向けのレシピ表現。 */
class PublicRecipeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $detail = $request->route('recipe') !== null;

        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'genre' => $this->genre?->value,
            'cook_minutes' => $this->cook_minutes,
            'servings' => $this->servings,
            'image_url' => $this->image_path ? Storage::disk('public')->url($this->image_path) : null,
            'ingredient_names' => collect($this->ingredients)->pluck('name')->values(),
            $this->mergeWhen($detail, [
                'ingredients' => $this->ingredients,
                'steps' => $this->steps,
            ]),
        ];
    }
}
