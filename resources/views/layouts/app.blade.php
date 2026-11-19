@php
    $judul = trim(strip_tags((string) ($header ?? '')));
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $judul !== '' ? $judul . ' - ' : '' }}{{ config('app.name', 'EduNexa') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<x-confirm-dialog />

<body class="font-sans">
    <a href="#konten"
        class="sr-only focus:not-sr-only focus:fixed focus:left-3 focus:top-3 focus:z-[60] focus:rounded-xl focus:bg-white focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-primary-800 focus:shadow-lg">
        Lewati ke konten
    </a>

    <div x-data="{ open: false }" @keydown.escape.window="open = false" class="min-h-screen lg:flex">
        <div x-show="open" x-cloak @click="open = false" class="fixed inset-0 z-30 bg-ink/40 lg:hidden"></div>

        @include('layouts.sidebar')

        <div class="flex min-w-0 flex-1 flex-col">
            <header
                class="flex items-center justify-between gap-3 border-b border-line bg-white px-4 py-2.5 lg:px-8 view-transition-name:topbar">
                <button type="button" @click="open = true" aria-label="Buka menu"
                    class="-ml-2 inline-flex h-11 w-11 items-center justify-center rounded-xl text-ink-soft transition-colors hover:bg-primary-50 lg:hidden">
                    <x-heroicon-o-bars-3 class="h-6 w-6" />
                </button>
                <p class="ml-auto text-sm font-medium text-ink-soft">{{ now()->translatedFormat('l, d F Y') }}</p>
            </header>

            <main id="konten" tabindex="-1" class="flex-1 p-4 focus:outline-none lg:p-8">
                @if (auth()->user()->isUnitReadOnly())
                    <div role="status"
                        class="mb-6 flex items-start gap-3 rounded-xl border border-amber-300 bg-amber-50 px-4 py-3 text-sm text-amber-900">
                        <x-heroicon-o-eye class="mt-0.5 h-5 w-5 flex-none" />
                        <p>
                            <strong>Mode hanya lihat.</strong>
                            {{ auth()->user()->unit->nama }} sedang nonaktif. Anda tetap bisa melihat data,
                            tetapi tidak dapat menambah, mengubah, atau menghapus.
                        </p>
                    </div>
                @endif

                @isset($header)
                    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
                        <h1 class="text-2xl font-bold text-ink">{{ $header }}</h1>
                        @isset($actions)
                            <div class="flex flex-wrap items-center gap-2">{{ $actions }}</div>
                        @endisset
                    </div>
                @endisset

                {{ $slot }}
            </main>
        </div>
    </div>
</body>

</html>
