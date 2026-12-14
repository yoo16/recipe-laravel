<?php

namespace Tests\Feature;

use Laravel\Ai\AnonymousAgent;
use Laravel\Ai\Exceptions\ProviderOverloadedException;
use Laravel\Ai\Exceptions\RateLimitedException;
use Tests\TestCase;

class AskApiTest extends TestCase
{
    public function test_mock_mode_returns_dummy_answer(): void
    {
        config(['ai.providers.gemini.key' => null]);

        $this->getJson('/api/ask?'.http_build_query(['q' => 'カレー']))
            ->assertOk()
            ->assertJsonPath('answer', fn ($a) => str_contains($a, 'カレー'));
    }

    public function test_real_mode_returns_gemini_answer(): void
    {
        config(['ai.providers.gemini.key' => 'test']);
        AnonymousAgent::fake(['ヨーグルトです。']);

        $this->getJson('/api/ask?'.http_build_query(['q' => '隠し味は？']))
            ->assertOk()
            ->assertJson(['answer' => 'ヨーグルトです。']);
    }

    public function test_q_is_required(): void
    {
        $this->getJson('/api/ask')->assertStatus(422)->assertJsonValidationErrors('q');
    }

    public function test_overloaded_provider_returns_503(): void
    {
        config(['ai.providers.gemini.key' => 'test']);
        AnonymousAgent::fake(fn () => throw new ProviderOverloadedException('overloaded'));

        $this->getJson('/api/ask?'.http_build_query(['q' => 'カレー']))
            ->assertStatus(503)
            ->assertJsonStructure(['message']);
    }

    public function test_rate_limited_provider_returns_429(): void
    {
        config(['ai.providers.gemini.key' => 'test']);
        AnonymousAgent::fake(fn () => throw new RateLimitedException('limited'));

        $this->getJson('/api/ask?'.http_build_query(['q' => 'カレー']))
            ->assertStatus(429)
            ->assertJsonStructure(['message']);
    }
}
