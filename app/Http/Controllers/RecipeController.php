<?php

namespace App\Http\Controllers;

use App\Enums\Genre;
use App\Models\Recipe;
use App\Services\GeminiRecipeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Throwable;

class RecipeController extends Controller
{
    public function index()
    {
        return view('admin.recipes.index', [
            'recipes' => Recipe::latest()->get(['id', 'title', 'description', 'genre', 'is_published', 'source', 'cook_minutes', 'servings']),
        ]);
    }

    public function create()
    {
        return view('admin.recipes.create');
    }

    public function store(Request $request)
    {
        $recipe = Recipe::create($this->validated($request));

        return redirect()->route('admin.recipes.show', $recipe);
    }

    public function show(Recipe $recipe)
    {
        return view('admin.recipes.show', ['recipe' => $recipe]);
    }

    public function edit(Recipe $recipe)
    {
        return view('admin.recipes.edit', ['recipe' => $recipe]);
    }

    public function update(Request $request, Recipe $recipe)
    {
        $recipe->update($this->validated($request));

        return redirect()->route('admin.recipes.show', $recipe);
    }

    public function destroy(Recipe $recipe)
    {
        $recipe->delete();

        return redirect()->route('admin.recipes.index');
    }

    /**
     * キーワードから Gemini でレシピ案を生成し、未公開の「AI 下書き」として保存して編集画面へ遷移する。
     * 公開(is_published)は管理者が内容を確認して行う。
     */
    public function suggest(Request $request, GeminiRecipeService $gemini)
    {
        $data = $request->validate(['keywords' => ['required', 'string', 'max:200']]);

        try {
            $draft = $gemini->suggest($data['keywords']);

            $recipe = Recipe::create([
                'title' => Str::limit((string) $draft['title'], 255, ''),
                'description' => isset($draft['description']) ? Str::limit((string) $draft['description'], 2000, '') : null,
                'servings' => $draft['servings'] ?? null,
                'cook_minutes' => $draft['cook_minutes'] ?? null,
                'ingredients' => collect($draft['ingredients'] ?? [])
                    ->map(fn ($i) => ['name' => (string) ($i['name'] ?? ''), 'amount' => (string) ($i['amount'] ?? '')])
                    ->filter(fn ($i) => $i['name'] !== '')->values()->all(),
                'steps' => collect($draft['steps'] ?? [])->map(fn ($s) => (string) $s)->filter()->values()->all(),
                'is_published' => false,
                'source' => Recipe::SOURCE_AI,
            ]);
        } catch (Throwable $e) {
            Log::error('RecipeController@suggest failed', ['error' => $e->getMessage()]);

            return back()->withErrors(['keywords' => 'AI 生成に失敗しました。時間をおいて再度お試しください。']);
        }

        return redirect()->route('admin.recipes.edit', $recipe);
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'genre' => ['nullable', Rule::enum(Genre::class)],
            'servings' => ['nullable', 'integer', 'min:1', 'max:100'],
            'cook_minutes' => ['nullable', 'integer', 'min:0', 'max:1440'],
            'ingredients' => ['required', 'array', 'min:1'],
            'ingredients.*.name' => ['required', 'string', 'max:100'],
            'ingredients.*.amount' => ['nullable', 'string', 'max:100'],
            'steps' => ['required', 'array', 'min:1'],
            'steps.*' => ['required', 'string', 'max:1000'],
            'is_published' => ['sometimes', 'boolean'],
            'image' => ['nullable', 'image', 'max:4096'],
        ]);

        $data['is_published'] = $request->boolean('is_published');
        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('recipes', 'public');
        }
        unset($data['image']);

        return $data;
    }
}
