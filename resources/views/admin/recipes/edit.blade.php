<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">レシピ編集</h2>
    </x-slot>

    <div class="mx-auto max-w-3xl py-8 sm:px-6 lg:px-8">
        <div class="rounded-lg bg-white p-6 shadow-sm">
            <x-recipe-form :recipe="$recipe" :action="route('admin.recipes.update', $recipe)" method="PUT" />
        </div>
    </div>
</x-app-layout>
