<nav class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center">
            <a href="{{ route('admin.recipes.index') }}" class="shrink-0">
                <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
            </a>
            <div class="ms-6 flex space-x-8 sm:-my-px sm:ms-10">
                <x-nav-link :href="route('admin.recipes.index')" :active="request()->routeIs('admin.recipes.*')">
                    レシピ
                </x-nav-link>
            </div>
        </div>
    </div>
</nav>
