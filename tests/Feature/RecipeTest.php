<?php

namespace Tests\Feature;

use App\Enums\Genre;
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

    public function test_genre_is_saved_and_validated_by_enum(): void
    {
        $base = ['title' => '麻婆豆腐', 'ingredients' => [['name' => '豆腐', 'amount' => '1丁']], 'steps' => ['炒める']];

        $this->post('/admin/recipes', $base + ['genre' => '中華'])->assertRedirect();
        $this->assertSame(Genre::Chinese, Recipe::first()->genre);

        $this->post('/admin/recipes', $base + ['genre' => 'エスニック'])->assertSessionHasErrors('genre');
        $this->post('/admin/recipes', $base + ['genre' => ''])->assertSessionHasNoErrors(); // 未設定は可
        $this->assertSame(2, Recipe::count());
    }

    public function test_genre_select_shows_current_value_in_edit_form(): void
    {
        $recipe = Recipe::create(['title' => 'カレー', 'genre' => '洋食', 'ingredients' => [['name' => '玉ねぎ']], 'steps' => ['煮る']]);

        $this->get("/admin/recipes/{$recipe->id}/edit")->assertOk()->assertSee('value="洋食" selected', false);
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

    public function test_show_displays_image_and_edit_has_back_link(): void
    {
        $recipe = Recipe::create([
            'title' => 'カレー',
            'image_path' => 'recipes/sample.jpg',
            'ingredients' => [['name' => '玉ねぎ', 'amount' => '1個']],
            'steps' => ['炒める'],
        ]);
        $noImage = Recipe::create(['title' => '画像なし', 'ingredients' => [['name' => '卵']], 'steps' => ['焼く']]);

        $this->get("/admin/recipes/{$recipe->id}")->assertOk()->assertSee('/storage/recipes/sample.jpg', false);
        $this->get("/admin/recipes/{$noImage->id}")->assertOk()->assertDontSee('<img', false);
        $this->get("/admin/recipes/{$recipe->id}/edit")->assertOk()
            ->assertSee(route('admin.recipes.show', $recipe), false)->assertSee('詳細に戻る')
            ->assertSeeInOrder(['保存', '戻る</a>'], false);
        $this->get('/admin/recipes/create')->assertOk()->assertSee(route('admin.recipes.index'), false)->assertSeeInOrder(['保存', '戻る</a>'], false);
    }

    public function test_steps_keep_submitted_order(): void
    {
        $this->post('/admin/recipes', [
            'title' => '順序',
            'ingredients' => [['name' => '卵', 'amount' => '1個']],
            'steps' => ['2番目だったもの', '1番目だったもの', '3番目'],
        ])->assertRedirect();

        $this->assertSame(['2番目だったもの', '1番目だったもの', '3番目'], Recipe::first()->steps);
    }

    public function test_step_form_has_move_buttons(): void
    {
        $this->get('/admin/recipes/create')->assertOk()->assertSee('上へ移動')->assertSee('下へ移動')->assertSee('aria-label="削除"', false);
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

    public function test_suggest_saves_unpublished_ai_recipe_and_redirects_to_edit(): void
    {
        config(['services.gemini.key' => 'test', 'services.gemini.mock' => false]);
        $draft = ['title' => 'AI丼', 'description' => 'd', 'servings' => 2, 'cook_minutes' => 10,
            'ingredients' => [['name' => '米', 'amount' => '1合']], 'steps' => ['炊く']];
        Http::fake(['generativelanguage.googleapis.com/*' => Http::response([
            'candidates' => [['content' => ['parts' => [['text' => json_encode($draft)]]]]],
        ])]);

        $response = $this->post('/admin/recipes/suggest', ['keywords' => '時短']);

        $recipe = Recipe::firstOrFail();
        $response->assertRedirect("/admin/recipes/{$recipe->id}/edit");
        $this->assertSame('AI丼', $recipe->title);
        $this->assertFalse($recipe->is_published);
        $this->assertSame('ai', $recipe->source);
        $this->assertSame([['name' => '米', 'amount' => '1合']], $recipe->ingredients);
        $this->get("/admin/recipes/{$recipe->id}/edit")->assertOk()->assertSee('AI が生成した下書き');
        $this->get('/admin/recipes')->assertSee('AI')->assertSee('未公開');
        $this->getJson('/api/public/recipes')->assertJsonCount(0, 'data'); // 公開 API には出ない
    }

    public function test_suggest_failure_returns_error(): void
    {
        config(['services.gemini.key' => 'test', 'services.gemini.mock' => false]);
        Http::fake(['*' => Http::response([], 500)]);

        $this
            ->post('/admin/recipes/suggest', ['keywords' => 'x'])
            ->assertSessionHasErrors('keywords');
        $this->assertSame(0, Recipe::count());
    }

    public function test_suggest_uses_mock_without_http(): void
    {
        config(['services.gemini.mock' => true]);
        Http::fake();

        $this->post('/admin/recipes/suggest', ['keywords' => '鶏むね肉'])->assertRedirect();
        $this->assertSame('ai', Recipe::firstOrFail()->source);
        Http::assertNothingSent();
    }
}
