<?php

namespace Tests\Feature;

use App\Models\Recipe;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicRecipeApiTest extends TestCase
{
    use RefreshDatabase;

    private function make(array $attrs = []): Recipe
    {
        return Recipe::create($attrs + [
            'title' => '親子丼',
            'cook_minutes' => 15,
            'ingredients' => [['name' => '卵', 'amount' => '2個'], ['name' => '鶏もも肉', 'amount' => '100g']],
            'steps' => ['切る', '煮る'],
            'is_published' => true,
        ]);
    }

    public function test_index_lists_only_published_recipes(): void
    {
        $this->make();
        $this->make(['title' => '下書き', 'is_published' => false]);

        $this->getJson('/api/public/recipes')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.title', '親子丼')
            ->assertJsonPath('data.0.ingredient_names', ['卵', '鶏もも肉'])
            ->assertJsonPath('data.0.image_url', null)
            ->assertJsonMissingPath('data.0.steps');
    }

    public function test_genre_is_exposed_in_index_and_show(): void
    {
        $recipe = $this->make(['genre' => '和食']);
        $this->make(['title' => '未設定']);

        $genres = collect($this->getJson('/api/public/recipes')->json('data'))->pluck('genre', 'title');
        $this->assertSame('和食', $genres['親子丼']);
        $this->assertNull($genres['未設定']);
        $this->getJson("/api/public/recipes/{$recipe->id}")->assertJsonPath('data.genre', '和食');
    }

    public function test_show_returns_ingredients_and_steps(): void
    {
        $recipe = $this->make();

        $this->getJson("/api/public/recipes/{$recipe->id}")
            ->assertOk()
            ->assertJsonPath('data.ingredients.0.amount', '2個')
            ->assertJsonPath('data.steps.1', '煮る');
    }

    public function test_unpublished_recipe_is_not_found(): void
    {
        $recipe = $this->make(['is_published' => false]);

        $this->getJson("/api/public/recipes/{$recipe->id}")->assertNotFound();
    }

    public function test_cors_header_for_allowed_origin(): void
    {
        $this->withHeaders(['Origin' => 'http://localhost:3000'])
            ->getJson('/api/public/recipes')
            ->assertHeader('Access-Control-Allow-Origin', 'http://localhost:3000');
    }
}
