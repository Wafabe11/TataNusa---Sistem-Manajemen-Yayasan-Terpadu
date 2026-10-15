<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'EduNexa') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    <style>[x-cloak] { display: none !important; }</style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 font-sans text-slate-800 antialiased">
    <div x-data="{ open: false }" class="min-h-screen lg:flex">
        <div x-show="open" x-cloak @click="open = false" class="fixed inset-0 z-30 bg-slate-900/40 lg:hidden"></div>

        @include('layouts.sidebar')

        <div class="flex min-w-0 flex-1 flex-col">
            <header class="flex items-center justify-between border-b border-slate-200 bg-white px-4 py-3 lg:px-8">
                <button @click="open = true" class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 lg:hidden">
                    <x-heroicon-o-bars-3 class="h-6 w-6" />
                </button>
                <p class="ml-auto text-sm font-medium text-slate-600">{{ now()->translatedFormat('l, d F Y') }}</p>
            </header>

            <main class="flex-1 p-4 lg:p-8">
                @if (auth()->user()->isUnitReadOnly())
                    <div role="status" class="mb-6 flex items-start gap-3 rounded-xl border border-amber-300 bg-amber-50 px-4 py-3 text-sm text-amber-800">
                        <x-heroicon-o-eye class="mt-0.5 h-5 w-5 flex-none" />
                        <p>
                            <strong>Mode hanya lihat.</strong>
                            {{ auth()->user()->unit->nama }} sedang nonaktif. Anda tetap bisa melihat data,
                            tetapi tidak dapat menambah, mengubah, atau menghapus.
                        </p>
                    </div>
                @endif

                @isset($header)
                    <div class="mb-6 text-2xl font-bold text-slate-900">{{ $header }}</div>
                @endisset

                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>