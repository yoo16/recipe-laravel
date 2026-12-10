<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">レシピ編集</h2>
    </x-slot>

    <div class="mx-auto max-w-6xl space-y-4 py-8 sm:px-6 lg:px-8">
        <div class="flex gap-4 text-sm text-gray-600">
            <a href="{{ route('admin.recipes.show', $recipe) }}" class="hover:underline">← 詳細に戻る</a>
            <a href="{{ route('admin.recipes.index') }}" class="hover:underline">一覧へ</a>
        </div>
        @if ($recipe->isAiDraft())
            <p class="rounded bg-yellow-50 p-2 text-sm text-yellow-800">AI が生成した下書きです（未公開）。内容を確認・編集してから「公開する」にチェックを入れて保存してください。</p>
        @endif
        <div class="rounded-lg bg-white p-6 shadow-sm">
            <x-recipe-form :recipe="$recipe" :action="route('admin.recipes.update', $recipe)" method="PUT" :back="route('admin.recipes.show', $recipe)" />
        </div>
    </div>
</x-app-layout>
