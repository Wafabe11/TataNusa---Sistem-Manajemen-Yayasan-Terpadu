<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk - {{ config('app.name', 'EduNexa') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    <style>[x-cloak] { display: none !important; }</style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-gray-100 p-4 font-sans antialiased">

    @php
        // Foto latar opsional: simpan di public/images/login-bg.jpg
        $bg = file_exists(public_path('images/login-bg.jpg')) ? asset('images/login-bg.jpg') : null;
    @endphp

    <div class="flex min-h-[700px] w-full max-w-6xl flex-col overflow-hidden rounded-[24px] bg-white shadow-2xl md:flex-row">

        {{-- Sisi kiri: identitas aplikasi (disembunyikan di HP) --}}
        <div class="relative hidden bg-gradient-to-br from-indigo-700 via-indigo-600 to-indigo-800 bg-cover bg-center md:flex md:w-5/12"
             @if ($bg) style="background-image: url('{{ $bg }}');" @endif>
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>

            <div class="absolute left-8 top-8 flex items-center gap-2 text-white">
                <x-heroicon-o-academic-cap class="h-7 w-7" />
                <span class="text-xl font-semibold tracking-wide">EduNexa</span>
            </div>

            <div class="absolute bottom-10 left-8 right-8 text-white">
                <h2 class="mb-4 text-3xl font-bold leading-snug">Jadwal, absensi, dan jurnal seluruh unit pendidikan dalam satu sistem.</h2>
                <p class="text-sm text-indigo-100">SD, SMP, SMK, dan Universitas di bawah satu yayasan.</p>
            </div>
        </div>

        {{-- Sisi kanan: form login --}}
        <div class="flex w-full items-center justify-center p-8 md:w-7/12 lg:p-20">
            <div class="w-full max-w-md">

                <div class="mb-6 flex items-center justify-center gap-2 text-indigo-600 md:hidden">
                    <x-heroicon-o-academic-cap class="h-7 w-7" />
                    <span class="text-xl font-semibold">EduNexa</span>
                </div>

                <div class="mb-10 text-center">
                    <h1 class="mb-3 text-3xl font-bold text-gray-900">Selamat datang kembali</h1>
                    <p class="text-sm text-gray-500">Masuk dengan username dan password dari Admin Unit Anda.</p>
                </div>

                <form action="{{ route('login') }}" method="POST" class="space-y-4" x-data="{ show: false }">
                    @csrf

                    {{-- Username --}}
                    <div class="rounded-xl border border-gray-300 bg-white px-4 py-2 transition focus-within:border-indigo-600 focus-within:ring-1 focus-within:ring-indigo-600 @error('username') border-red-400 @enderror">
                        <label for="username" class="block text-xs font-medium text-gray-500">Username</label>
                        <input type="text" name="username" id="username" value="{{ old('username') }}"
                               required autofocus autocomplete="username" placeholder="contoh: budi.santoso"
                               class="mt-1 block w-full border-0 bg-transparent p-0 text-gray-900 placeholder-gray-400 outline-none focus:ring-0 sm:text-sm">
                    </div>

                    {{-- Password --}}
                    <div class="rounded-xl border border-gray-300 bg-white px-4 py-2 transition focus-within:border-indigo-600 focus-within:ring-1 focus-within:ring-indigo-600">
                        <label for="password" class="block text-xs font-medium text-gray-500">Password</label>
                        <div class="flex items-center">
                            <input id="password" name="password" :type="show ? 'text' : 'password'"
                                   required autocomplete="current-password" placeholder="••••••••••••"
                                   class="mt-1 block w-full border-0 bg-transparent p-0 text-gray-900 placeholder-gray-400 outline-none focus:ring-0 sm:text-sm">
                            <button type="button" @click="show = !show" class="ml-2 text-gray-400 hover:text-gray-600"
                                    :aria-label="show ? 'Sembunyikan password' : 'Tampilkan password'">
                                <x-heroicon-o-eye x-show="!show" class="h-5 w-5" />
                                <x-heroicon-o-eye-slash x-show="show" x-cloak class="h-5 w-5" />
                            </button>
                        </div>
                    </div>

                    {{-- Pesan error (generik, sesuai F1.8) --}}
                    @if ($errors->any())
                        <div role="alert" class="rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <div class="pt-4">
                        <button type="submit"
                                class="flex w-full justify-center rounded-full border border-transparent bg-indigo-600 px-4 py-3.5 text-sm font-bold text-white shadow-sm transition-colors hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                            Masuk
                        </button>
                    </div>
                </form>

                <p class="mt-8 text-center text-sm text-gray-500">
                    Lupa password atau belum punya akun? Hubungi admin unit atau administrator yayasan Anda.
                </p>
            </div>
        </div>
    </div>
</body>
</html>