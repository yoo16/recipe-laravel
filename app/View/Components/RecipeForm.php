<?php

namespace App\View\Components;

use App\Models\Recipe;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

/** レシピの作成・編集フォーム。フォームの初期値づくりをここに集約する。 */
class RecipeForm extends Component
{
    /**
     * @param  Recipe|array|null  $recipe  Recipe モデル / AI の下書き配列 / null(新規)
     */
    public function __construct(
        public string $action,
        public string $method = 'POST',
        public Recipe|array|null $recipe = null,
        public ?string $back = null, // 「戻る」ボタンの遷移先(省略時は非表示)
    ) {}

    /** 初期値。優先順位: 直前の入力(old) > $recipe の値 > $default */
    public function value(string $key, mixed $default = ''): mixed
    {
        return old($key, data_get($this->recipe, $key) ?? $default);
    }

    /** 材料の初期配列(空なら空の1行)。 */
    public function ingredients(): array
    {
        return array_values($this->value('ingredients', []) ?: [['name' => '', 'amount' => '']]);
    }

    /** 手順の初期配列(空なら空の1行)。 */
    public function steps(): array
    {
        return array_values($this->value('steps', []) ?: ['']);
    }

    public function render(): View
    {
        return view('components.recipe-form');
    }
}
