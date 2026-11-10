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

<body class="flex min-h-screen items-center justify-center p-4 font-sans">
    <main class="w-full max-w-md rounded-3xl border border-line bg-white p-6 shadow-card sm:p-10">
        <div class="mb-6 flex items-center justify-center gap-2 text-primary-800">
            <x-heroicon-o-academic-cap class="h-7 w-7" />
            <span class="text-xl font-semibold">EduNexa</span>
        </div>

        <h1 class="text-center text-2xl font-bold text-ink">Ganti password Anda</h1>
        <p class="mt-2 text-center text-sm text-ink-soft">
            Password Anda masih bersifat sementara. Buat password baru yang hanya Anda yang tahu, sebelum melanjutkan.
        </p>

        <form method="POST" action="{{ route('password.force.update') }}" class="mt-8">
            @csrf
            @method('PUT')

            <x-password-fields>
                <x-btn type="submit" class="w-full" ::disabled="!ok">Simpan password baru</x-btn>
            </x-password-fields>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="mt-4 text-center">
            @csrf
            <x-btn type="submit" variant="ghost" size="sm">Keluar</x-btn>
        </form>
    </main>
</body>

</html>
