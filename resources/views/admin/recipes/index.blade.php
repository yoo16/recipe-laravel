<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-800">レシピ一覧</h2>
            <a href="{{ route('admin.recipes.create') }}" class="rounded bg-gray-800 px-4 py-2 text-sm text-white">新規作成</a>
        </div>
    </x-slot>

    <div class="mx-auto max-w-6xl py-8 sm:px-6 lg:px-8">
        @if ($recipes->isEmpty())
            <p class="text-gray-500">まだレシピがありません。</p>
        @endif

        <ul class="space-y-3">
            @foreach ($recipes as $recipe)
                <li class="rounded-lg bg-white p-4 shadow-sm">
                    <a href="{{ route('admin.recipes.show', $recipe) }}" class="font-semibold text-gray-800 hover:underline">{{ $recipe->title }}</a>
                    @include('admin.recipes._badges')
                    @include('admin.recipes._meta')
                    @if ($recipe->description)
                        <p class="mt-1 text-sm text-gray-600">{{ $recipe->description }}</p>
                    @endif
                </li>
            @endforeach
        </ul>
    </div>
</x-app-layout>
