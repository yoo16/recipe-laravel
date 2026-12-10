<p class="text-sm text-gray-500">{{ collect([
    $recipe->genre?->value,
    $recipe->cook_minutes ? "{$recipe->cook_minutes}分" : null,
    $recipe->servings ? "{$recipe->servings}人分" : null,
])->filter()->join(' / ') }}</p>
