<?php

namespace App\Services;

use App\Ai\Agents\RecipeSuggester;
use RuntimeException;

class GeminiRecipeService
{
    /**
     * キーワードからレシピ案(JSON)を生成する。
     *
     * @return array{title:string,description:string,servings:int,cook_minutes:int,ingredients:array<int,array{name:string,amount:string}>,steps:array<int,string>}
     */
    public function suggest(string $keywords): array
    {
        if (config('services.gemini.mock') || ! config('ai.providers.gemini.key')) {
            return $this->mock($keywords);
        }

        $response = (new RecipeSuggester)->prompt(
            "キーワード: {$keywords}",
            provider: 'gemini',
            model: config('services.gemini.model'),
        );

        $data = $response->toArray();

        if (empty($data['title'])) {
            throw new RuntimeException('Gemini の応答を解釈できませんでした。');
        }

        return $data;
    }

    /** API を呼ばないモック応答。 */
    private function mock(string $keywords): array
    {
        return [
            'title' => "{$keywords}のかんたんレシピ（モック）",
            'description' => "「{$keywords}」から生成したダミーのレシピです。",
            'servings' => 2,
            'cook_minutes' => 20,
            'ingredients' => [
                ['name' => $keywords, 'amount' => '200g'],
                ['name' => '醤油', 'amount' => '大さじ1'],
                ['name' => '砂糖', 'amount' => '小さじ1'],
            ],
            'steps' => [
                "{$keywords}を食べやすい大きさに切る。",
                'フライパンで火が通るまで焼く。',
                '調味料を加えて全体にからめる。',
            ],
        ];
    }
}
