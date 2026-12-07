<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gray-100 text-gray-800">
        <div class="min-h-screen flex flex-col items-center justify-center">
            <h1 class="text-3xl font-semibold">{{ config('app.name', 'Laravel') }}</h1>
            <p class="mt-2 text-gray-500">レシピアプリ</p>

            @if (Route::has('login'))
                <nav class="mt-6 flex gap-4">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="rounded bg-gray-800 px-4 py-2 text-sm text-white">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="rounded bg-gray-800 px-4 py-2 text-sm text-white">ログイン</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="rounded border border-gray-300 px-4 py-2 text-sm">ユーザー登録</a>
                        @endif
                    @endauth
                </nav>
            @endif
        </div>
    </body>
</html>
