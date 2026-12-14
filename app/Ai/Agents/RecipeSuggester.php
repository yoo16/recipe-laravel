<?php

namespace App\Ai\Agents;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Attributes\Timeout;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\HasStructuredOutput;
use Laravel\Ai\Promptable;
use Stringable;

#[Timeout(60)]
class RecipeSuggester implements Agent, HasStructuredOutput
{
    use Promptable;

    public function instructions(): Stringable|string
    {
        return '与えられたキーワードに合う家庭向けレシピを、日本語で1つ提案してください。';
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'title' => $schema->string()->required(),
            'description' => $schema->string()->required(),
            'servings' => $schema->integer()->required(),
            'cook_minutes' => $schema->integer()->required(),
            'ingredients' => $schema->array()->items(
                $schema->object([
                    'name' => $schema->string()->required(),
                    'amount' => $schema->string()->required(),
                ])
            )->required(),
            'steps' => $schema->array()->items($schema->string())->required(),
        ];
    }
}
