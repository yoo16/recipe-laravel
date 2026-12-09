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
                <x-secondary-button x-on:click="ingredients.splice(i, 1)" x-bind:disabled="ingredients.length === 1">削除</x-secondary-button>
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
                <x-secondary-button x-on:click="steps.splice(i, 1)" x-bind:disabled="steps.length === 1">削除</x-secondary-button>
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

    <x-primary-button>保存</x-primary-button>
</form>
