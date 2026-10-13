<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Ganti Password - {{ config('app.name', 'EduNexa') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-gray-100 p-4 font-sans antialiased">
    <div class="w-full max-w-md rounded-[24px] bg-white p-8 shadow-2xl lg:p-12">
        <div class="mb-6 flex items-center justify-center gap-2 text-violet-600">
            <x-heroicon-o-academic-cap class="h-7 w-7" />
            <span class="text-xl font-semibold">EduNexa</span>
        </div>

        <h1 class="text-center text-2xl font-bold text-gray-900">Ganti password Anda</h1>
        <p class="mt-2 text-center text-sm text-gray-500">
            Password Anda masih bersifat sementara. Buat password baru sebelum melanjutkan.
        </p>

        <form method="POST" action="{{ route('password.force.update') }}" class="mt-8 space-y-4">
            @csrf
            @method('PUT')

            <div class="rounded-xl border border-gray-300 px-4 py-2 transition focus-within:border-violet-600 focus-within:ring-1 focus-within:ring-violet-600">
                <label for="password" class="block text-xs font-medium text-gray-500">Password baru</label>
                <input type="password" name="password" id="password" required autofocus autocomplete="new-password"
                       class="mt-1 block w-full border-0 bg-transparent p-0 text-gray-900 outline-none focus:ring-0 sm:text-sm">
            </div>

            <div class="rounded-xl border border-gray-300 px-4 py-2 transition focus-within:border-violet-600 focus-within:ring-1 focus-within:ring-violet-600">
                <label for="password_confirmation" class="block text-xs font-medium text-gray-500">Ulangi password baru</label>
                <input type="password" name="password_confirmation" id="password_confirmation" required autocomplete="new-password"
                       class="mt-1 block w-full border-0 bg-transparent p-0 text-gray-900 outline-none focus:ring-0 sm:text-sm">
            </div>

            @if ($errors->any())
                <div role="alert" class="rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</div>
            @endif

            <button type="submit"
                    class="flex w-full justify-center rounded-full bg-violet-600 px-4 py-3.5 text-sm font-bold text-white shadow-sm transition-colors hover:bg-violet-700 focus:outline-none focus:ring-2 focus:ring-violet-500 focus:ring-offset-2">
                Simpan password baru
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="mt-4 text-center">
            @csrf
            <button type="submit" class="text-sm text-gray-500 hover:text-gray-700">Keluar</button>
        </form>
    </div>
</body>
</html>