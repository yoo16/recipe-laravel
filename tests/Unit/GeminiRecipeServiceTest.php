<?php

namespace Tests\Unit;

use App\Ai\Agents\RecipeSuggester;
use App\Services\GeminiRecipeService;
use Tests\TestCase;

class GeminiRecipeServiceTest extends TestCase
{
    public function test_mock_mode_returns_dummy_recipe_without_calling_ai(): void
    {
        config(['services.gemini.mock' => true]);
        RecipeSuggester::fake()->preventStrayPrompts();

        $recipe = app(GeminiRecipeService::class)->suggest('鶏肉');

        $this->assertStringContainsString('鶏肉', $recipe['title']);
        RecipeSuggester::assertNeverPrompted();
    }

    public function test_real_mode_uses_agent_structured_output(): void
    {
        config(['services.gemini.mock' => false, 'ai.providers.gemini.key' => 'test-key']);
        $fake = [
            'title' => '親子丼', 'description' => '定番', 'servings' => 2, 'cook_minutes' => 15,
            'ingredients' => [['name' => '卵', 'amount' => '3個']], 'steps' => ['煮る'],
        ];
        RecipeSuggester::fake([$fake]);

        $recipe = app(GeminiRecipeService::class)->suggest('鶏肉');

        $this->assertSame('親子丼', $recipe['title']);
        RecipeSuggester::assertPrompted(fn ($p) => str_contains($p->prompt, '鶏肉'));
    }
}
