<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">レシピ作成</h2>
    </x-slot>

    <div class="mx-auto max-w-3xl space-y-8 py-8 sm:px-6 lg:px-8">
        <section class="rounded-lg bg-white p-6 shadow-sm">
            <h3 class="font-semibold text-gray-800">AI でレシピ案を作る</h3>
            <p class="text-sm text-gray-500">キーワード（例: 鶏むね肉 時短 さっぱり）から下書きを生成し、フォームに反映します。</p>
            <form method="POST" action="{{ route('recipes.suggest') }}" class="mt-3 flex gap-2"
                  x-data="{ processing: false }" x-on:submit="processing = true">
                @csrf
                <x-text-input name="keywords" class="w-full" :value="old('keywords')" />
                <x-primary-button x-bind:disabled="processing">
                    <span x-text="processing ? '生成中…' : '生成'">生成</span>
                </x-primary-button>
            </form>
            <x-input-error :messages="$errors->get('keywords')" class="mt-2" />
        </section>

        <section class="rounded-lg bg-white p-6 shadow-sm">
            @if ($draft)
                <p class="mb-4 rounded bg-yellow-50 p-2 text-sm text-yellow-800">AI の下書きです。内容を確認・編集してから保存してください。</p>
            @endif
            @include('recipes._form', ['recipe' => $draft, 'action' => route('recipes.store'), 'method' => 'POST'])
        </section>
    </div>
</x-app-layout>
