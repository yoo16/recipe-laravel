<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">{{ $recipe->title }}</h2>
    </x-slot>

    <div class="mx-auto max-w-6xl space-y-6 py-8 sm:px-6 lg:px-8">
        <div class="rounded-lg bg-white p-6 shadow-sm">
            @if ($recipe->image_path)
                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($recipe->image_path) }}"
                     alt="{{ $recipe->title }}" class="mb-4 max-h-96 w-full rounded-lg object-cover">
            @endif
            <div class="mb-1 flex gap-2">@include('admin.recipes._badges')</div>
            @include('admin.recipes._meta')
            @if ($recipe->description)
                <p class="mt-2 text-gray-700">{{ $recipe->description }}</p>
            @endif

            <h3 class="mt-6 font-semibold">材料</h3>
            <ul class="mt-2 divide-y">
                @foreach ($recipe->ingredients as $ingredient)
                    <li class="flex justify-between py-1">
                        <span>{{ $ingredient['name'] }}</span>
                        <span class="text-gray-500">{{ $ingredient['amount'] ?? '' }}</span>
                    </li>
                @endforeach
            </ul>

            <h3 class="mt-6 font-semibold">手順</h3>
            <ol class="mt-2 list-decimal space-y-2 pl-5">
                @foreach ($recipe->steps as $step)
                    <li>{{ $step }}</li>
                @endforeach
            </ol>
        </div>

        <div class="flex gap-3">
            <a href="{{ route('admin.recipes.edit', $recipe) }}" class="rounded bg-gray-800 px-4 py-2 text-sm text-white">編集</a>
            <form method="POST" action="{{ route('admin.recipes.destroy', $recipe) }}" onsubmit="return confirm('削除しますか？')">
                @csrf
                @method('DELETE')
                <button class="rounded bg-red-600 px-4 py-2 text-sm text-white">削除</button>
            </form>
            <a href="{{ route('admin.recipes.index') }}" class="px-4 py-2 text-sm text-gray-600">一覧へ</a>
        </div>
    </div>
</x-app-layout>
