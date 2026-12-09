<?php

namespace Tests\Feature;

use App\Models\Recipe;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class RecipeTest extends TestCase
{
    use RefreshDatabase;

    public function test_recipe_can_be_created(): void
    {
        $this->post('/admin/recipes', [
            'title' => '親子丼',
            'ingredients' => [['name' => '卵', 'amount' => '2個']],
            'steps' => ['煮る'],
        ])->assertRedirect();

        $recipe = Recipe::first();
        $this->assertSame('卵', $recipe->ingredients[0]['name']);
        $this->get("/admin/recipes/{$recipe->id}")->assertOk();
    }

    public function test_recipe_pages_render_as_blade(): void
    {
        $recipe = Recipe::create([
            'title' => 'カレー',
            'ingredients' => [['name' => '玉ねぎ', 'amount' => '1個']],
            'steps' => ['炒める'],
        ]);

        $this->get('/admin/recipes')->assertOk()->assertViewIs('admin.recipes.index')->assertSee('カレー');
        $this->get('/admin/recipes/create')->assertOk()->assertViewIs('admin.recipes.create');
        $this->get("/admin/recipes/{$recipe->id}")->assertOk()->assertSee('玉ねぎ')->assertSee('炒める');
        $this->get("/admin/recipes/{$recipe->id}/edit")->assertOk()->assertSee('玉ねぎ');
        $this->get('/')->assertRedirect('/admin/recipes');
    }

    public function test_recipe_can_be_updated_and_deleted(): void
    {
        $recipe = Recipe::create([
            'title' => 'カレー',
            'ingredients' => [['name' => '玉ねぎ', 'amount' => '1個']],
            'steps' => ['炒める'],
        ]);

        $this->put("/admin/recipes/{$recipe->id}", [
            'title' => 'ポークカレー',
            'ingredients' => [['name' => '豚肉', 'amount' => '200g']],
            'steps' => ['煮込む'],
        ])->assertRedirect("/admin/recipes/{$recipe->id}");
        $this->assertSame('ポークカレー', $recipe->fresh()->title);

        $this->delete("/admin/recipes/{$recipe->id}")->assertRedirect('/admin/recipes');
        $this->assertNull($recipe->fresh());
    }

    public function test_suggest_redirects_to_create_with_ai_draft(): void
    {
        config(['services.gemini.key' => 'test', 'services.gemini.mock' => false]);
        $draft = ['title' => 'AI丼', 'description' => 'd', 'servings' => 2, 'cook_minutes' => 10,
            'ingredients' => [['name' => '米', 'amount' => '1合']], 'steps' => ['炊く']];
        Http::fake(['generativelanguage.googleapis.com/*' => Http::response([
            'candidates' => [['content' => ['parts' => [['text' => json_encode($draft)]]]]],
        ])]);

        $this
            ->post('/admin/recipes/suggest', ['keywords' => '時短'])
            ->assertRedirect('/admin/recipes/create')
            ->assertSessionHas('draft.title', 'AI丼');
    }

    public function test_suggest_failure_returns_error(): void
    {
        config(['services.gemini.key' => 'test', 'services.gemini.mock' => false]);
        Http::fake(['*' => Http::response([], 500)]);

        $this
            ->post('/admin/recipes/suggest', ['keywords' => 'x'])
            ->assertSessionHasErrors('keywords');
    }

    public function test_suggest_uses_mock_without_http(): void
    {
        config(['services.gemini.mock' => true]);
        Http::fake();

        $this
            ->post('/admin/recipes/suggest', ['keywords' => '鶏むね肉'])
            ->assertRedirect('/admin/recipes/create')
            ->assertSessionHas('draft.title');
        Http::assertNothingSent();
    }
}
