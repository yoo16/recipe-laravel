<?php

namespace App\Models;

use App\Enums\Genre;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'description', 'genre', 'servings', 'cook_minutes', 'ingredients', 'steps', 'is_published', 'source', 'image_path'])]
class Recipe extends Model
{
    public const SOURCE_MANUAL = 'manual';

    public const SOURCE_AI = 'ai';

    protected function casts(): array
    {
        return [
            'genre' => Genre::class,
            'ingredients' => 'array',
            'steps' => 'array',
            'is_published' => 'boolean',
        ];
    }

    public function isAiDraft(): bool
    {
        return $this->source === self::SOURCE_AI && ! $this->is_published;
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }
}
