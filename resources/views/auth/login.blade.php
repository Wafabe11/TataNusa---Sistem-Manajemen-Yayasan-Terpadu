<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk - {{ config('app.name', 'EduNexa') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex min-h-screen items-center justify-center p-4 font-sans">

    @php
        // Foto latar opsional: simpan di public/images/login-bg.jpg
        $bg = file_exists(public_path('images/Login-bg.png')) ? asset('images/Login-bg.png') : null;
    @endphp

    <main
        class="flex min-h-[640px] w-full max-w-6xl flex-col overflow-hidden rounded-3xl border border-line bg-white shadow-card md:flex-row">

        <section aria-label="Tentang EduNexa"
            class="relative hidden bg-primary-800 bg-cover bg-center md:flex md:w-5/12"
            @if ($bg) style="background-image: url('{{ $bg }}');" @endif>
            @if ($bg)
                <div class="absolute inset-0 bg-gradient-to-t from-primary-900/90 via-primary-900/30 to-transparent">
                </div>
            @endif

            <div class="absolute left-8 top-8 flex items-center gap-2 text-white">
                <x-heroicon-o-academic-cap class="h-7 w-7" />
                <span class="text-xl font-semibold">TataNusa</span>
            </div>

            <div class="absolute bottom-10 left-8 right-8 text-white">
                <p class="mb-4 text-3xl font-bold leading-snug">Jadwal, absensi, dan jurnal seluruh unit pendidikan
                    dalam satu sistem.</p>
                <p class="text-sm text-primary-100">SD, SMP, SMK, dan Universitas di bawah satu yayasan.</p>
            </div>
        </section>

        <section class="flex w-full items-center justify-center p-6 sm:p-10 md:w-7/12 lg:p-16">
            <div class="w-full max-w-md">

                <div class="mb-8 flex items-center justify-center gap-2 text-primary-800 md:hidden">
                    <x-heroicon-o-academic-cap class="h-7 w-7" />
                    <span class="text-xl font-semibold">EduNexa</span>
                </div>

                <div class="mb-10 text-center">
                    <h1 class="mb-3 text-3xl font-bold text-ink">Selamat datang kembali</h1>
                    <p class="text-sm text-ink-soft">Masuk dengan username dan password dari administrator Anda.</p>
                </div>

                <form action="{{ route('login') }}" method="POST" class="space-y-4" x-data="{ show: false }">
                    @csrf

                    <div
                        class="rounded-xl border bg-white px-4 py-2 transition focus-within:border-primary-700 focus-within:ring-1 focus-within:ring-primary-700 {{ $errors->has('username') ? 'border-red-500' : 'border-primary-500' }}">
                        <label for="username" class="block text-xs font-medium text-ink-soft">Username</label>
                        <input type="text" name="username" id="username" value="{{ old('username') }}" required
                            autofocus autocomplete="username" placeholder="contoh: Budi123"
                            @if ($errors->any()) aria-invalid="true" aria-describedby="login-error" @endif
                            class="mt-1 block w-full border-0 bg-transparent p-0 text-sm text-ink placeholder:text-ink-muted focus:outline-none focus:ring-0">
                    </div>

                    <div
                        class="rounded-xl border border-primary-500 bg-white px-4 py-2 transition focus-within:border-primary-700 focus-within:ring-1 focus-within:ring-primary-700">
                        <label for="password" class="block text-xs font-medium text-ink-soft">Password</label>
                        <div class="flex items-center">
                            <input id="password" name="password" :type="show ? 'text' : 'password'" type="password"
                                required autocomplete="current-password" placeholder="••••••••••••"
                                class="mt-1 block w-full border-0 bg-transparent p-0 text-sm text-ink placeholder:text-ink-muted focus:outline-none focus:ring-0">
                            <button type="button" @click="show = !show"
                                class="-my-2 -mr-3 ml-1 inline-flex h-11 w-11 flex-none items-center justify-center rounded-xl text-ink-soft hover:text-ink"
                                :aria-label="show ? 'Sembunyikan password' : 'Tampilkan password'"
                                :aria-pressed="show">
                                <x-heroicon-o-eye x-show="!show" class="h-5 w-5" />
                                <x-heroicon-o-eye-slash x-show="show" x-cloak class="h-5 w-5" />
                            </button>
                        </div>
                    </div>

                    @if ($errors->any())
                        <div id="login-error" role="alert"
                            class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <div class="pt-4">
                        <button type="submit"
                            class="flex min-h-[48px] w-full items-center justify-center rounded-full bg-primary-800 px-4 py-3 text-sm font-bold text-white shadow-sm transition-colors hover:bg-primary-900">
                            Masuk
                        </button>
                    </div>
                </form>

                <p class="mt-8 text-center text-sm text-ink-soft">
                    Lupa password atau belum punya akun? Hubungi admin unit atau administrator yayasan Anda.
                </p>
            </div>
        </section>
    </main>
</body>

</html>
