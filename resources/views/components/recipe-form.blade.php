<form method="POST" action="{{ $action }}" class="space-y-6" enctype="multipart/form-data"
      x-data="{ ingredients: @js($ingredients()), steps: @js($steps()) }">
    @csrf
    @if ($method === 'PUT')
        @method('PUT')
    @endif

    <div>
        <x-input-label for="title" value="タイトル" />
        <x-text-input id="title" name="title" class="mt-1 block w-full" :value="$value('title')" />
        <x-input-error :messages="$errors->get('title')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="description" value="説明" />
        <textarea id="description" name="description" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ $value('description') }}</textarea>
        <x-input-error :messages="$errors->get('description')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="genre" value="ジャンル" />
        <select id="genre" name="genre" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            <option value="">未設定</option>
            @foreach (\App\Enums\Genre::cases() as $genre)
                <option value="{{ $genre->value }}" @selected($value('genre') instanceof \App\Enums\Genre ? $value('genre') === $genre : $value('genre') === $genre->value)>{{ $genre->value }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('genre')" class="mt-2" />
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <x-input-label for="servings" value="人数" />
            <x-text-input id="servings" name="servings" type="number" class="mt-1 block w-full" :value="$value('servings')" />
            <x-input-error :messages="$errors->get('servings')" class="mt-2" />
        </div>
        <div>
            <x-input-label for="cook_minutes" value="調理時間(分)" />
            <x-text-input id="cook_minutes" name="cook_minutes" type="number" class="mt-1 block w-full" :value="$value('cook_minutes')" />
            <x-input-error :messages="$errors->get('cook_minutes')" class="mt-2" />
        </div>
    </div>

    <div>
        <x-input-label value="材料" />
        <template x-for="(ing, i) in ingredients" :key="i">
            <div class="mt-2 flex gap-2">
                <x-text-input placeholder="材料名" class="w-2/3" x-bind:name="`ingredients[${i}][name]`" x-model="ing.name" />
                <x-text-input placeholder="分量" class="w-1/3" x-bind:name="`ingredients[${i}][amount]`" x-model="ing.amount" />
                <button type="button" class="shrink-0 rounded p-2 text-gray-400 transition hover:text-red-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 disabled:opacity-25 disabled:hover:text-gray-400" aria-label="削除" title="削除" x-on:click="ingredients.splice(i, 1)" x-bind:disabled="ingredients.length === 1"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4" aria-hidden="true"><path fill-rule="evenodd" d="M8.75 1A2.75 2.75 0 0 0 6 3.75v.443c-.795.077-1.584.176-2.365.298a.75.75 0 1 0 .23 1.482l.149-.022.841 10.518A2.75 2.75 0 0 0 7.596 19h4.807a2.75 2.75 0 0 0 2.742-2.53l.841-10.52.149.023a.75.75 0 0 0 .23-1.482A41.03 41.03 0 0 0 14 4.193V3.75A2.75 2.75 0 0 0 11.25 1h-2.5ZM10 4c.84 0 1.673.025 2.5.075V3.75c0-.69-.56-1.25-1.25-1.25h-2.5c-.69 0-1.25.56-1.25 1.25v.325C8.327 4.025 9.16 4 10 4ZM8.58 7.72a.75.75 0 0 0-1.5.06l.3 7.5a.75.75 0 1 0 1.5-.06l-.3-7.5Zm4.34.06a.75.75 0 1 0-1.5-.06l-.3 7.5a.75.75 0 1 0 1.5.06l.3-7.5Z" clip-rule="evenodd"/></svg></button>
            </div>
        </template>
        <x-input-error :messages="array_merge($errors->get('ingredients'), \Illuminate\Support\Arr::flatten($errors->get('ingredients.*')))" class="mt-2" />
        <x-secondary-button class="mt-2" x-on:click="ingredients.push({ name: '', amount: '' })">＋ 材料を追加</x-secondary-button>
    </div>

    <div>
        <x-input-label value="手順" />
        <template x-for="(step, i) in steps" :key="i">
            <div class="mt-2 flex gap-2">
                <span class="w-6 pt-2 text-gray-500" x-text="`${i + 1}.`"></span>
                <textarea rows="2" class="block w-full rounded-md border-gray-300 shadow-sm" x-bind:name="`steps[${i}]`" x-model="steps[i]"></textarea>
                <div class="flex flex-col gap-1">
                    <x-secondary-button class="!px-3 !py-1" aria-label="上へ移動" x-bind:disabled="i === 0"
                        x-on:click="steps.splice(i - 1, 2, steps[i], steps[i - 1])">↑</x-secondary-button>
                    <x-secondary-button class="!px-3 !py-1" aria-label="下へ移動" x-bind:disabled="i === steps.length - 1"
                        x-on:click="steps.splice(i, 2, steps[i + 1], steps[i])">↓</x-secondary-button>
                </div>
                <button type="button" class="shrink-0 rounded p-2 text-gray-400 transition hover:text-red-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 disabled:opacity-25 disabled:hover:text-gray-400" aria-label="削除" title="削除" x-on:click="steps.splice(i, 1)" x-bind:disabled="steps.length === 1"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4" aria-hidden="true"><path fill-rule="evenodd" d="M8.75 1A2.75 2.75 0 0 0 6 3.75v.443c-.795.077-1.584.176-2.365.298a.75.75 0 1 0 .23 1.482l.149-.022.841 10.518A2.75 2.75 0 0 0 7.596 19h4.807a2.75 2.75 0 0 0 2.742-2.53l.841-10.52.149.023a.75.75 0 0 0 .23-1.482A41.03 41.03 0 0 0 14 4.193V3.75A2.75 2.75 0 0 0 11.25 1h-2.5ZM10 4c.84 0 1.673.025 2.5.075V3.75c0-.69-.56-1.25-1.25-1.25h-2.5c-.69 0-1.25.56-1.25 1.25v.325C8.327 4.025 9.16 4 10 4ZM8.58 7.72a.75.75 0 0 0-1.5.06l.3 7.5a.75.75 0 1 0 1.5-.06l-.3-7.5Zm4.34.06a.75.75 0 1 0-1.5-.06l-.3 7.5a.75.75 0 1 0 1.5.06l.3-7.5Z" clip-rule="evenodd"/></svg></button>
            </div>
        </template>
        <x-input-error :messages="array_merge($errors->get('steps'), \Illuminate\Support\Arr::flatten($errors->get('steps.*')))" class="mt-2" />
        <x-secondary-button class="mt-2" x-on:click="steps.push('')">＋ 手順を追加</x-secondary-button>
    </div>

    <div>
        <x-input-label for="image" value="料理写真" />
        <input id="image" name="image" type="file" accept="image/*" class="mt-1 block w-full" />
        <x-input-error :messages="$errors->get('image')" class="mt-2" />
    </div>

    <label class="flex items-center gap-2">
        <input type="hidden" name="is_published" value="0">
        <input type="checkbox" name="is_published" value="1" class="rounded border-gray-300" @checked($value('is_published', false))>
        <span>公開する（React サイトに表示）</span>
    </label>

    <div class="flex items-center gap-3">
        <x-primary-button>保存</x-primary-button>
        @if ($back)
            <a href="{{ $back }}" class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-xs font-semibold uppercase tracking-widest text-gray-700 shadow-sm transition duration-150 ease-in-out hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">戻る</a>
        @endif
    </div>
</form>
