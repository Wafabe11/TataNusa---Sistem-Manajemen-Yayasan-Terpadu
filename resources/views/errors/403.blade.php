<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akses ditolak - EduNexa</title>
    @vite('resources/css/app.css')
</head>

<body class="flex min-h-screen items-center justify-center p-4 font-sans">
    <main class="w-full max-w-md rounded-3xl border border-line bg-white p-10 text-center shadow-card">
        <p class="text-5xl font-bold text-primary-800">403</p>
        <h1 class="mt-4 text-xl font-bold text-ink">Akses ditolak</h1>
        <p class="mt-2 text-sm text-ink-soft">
            {{ $exception->getMessage() ?: 'Anda tidak memiliki izin untuk membuka halaman ini.' }}</p>
        <x-btn :href="url('/')" class="mt-6">Kembali</x-btn>
    </main>
</body>

</html>
