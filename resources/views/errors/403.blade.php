<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akses ditolak - EduNexa</title>
    @vite('resources/css/app.css')
</head>
<body class="flex min-h-screen items-center justify-center bg-gray-100 p-4 font-sans antialiased">
    <div class="w-full max-w-md rounded-2xl bg-white p-10 text-center shadow-xl">
        <p class="text-5xl font-bold text-violet-600">403</p>
        <h1 class="mt-4 text-xl font-bold text-gray-900">Akses ditolak</h1>
        <p class="mt-2 text-sm text-gray-500">{{ $exception->getMessage() ?: 'Anda tidak memiliki izin untuk membuka halaman ini.' }}</p>
        <a href="{{ url('/') }}" class="mt-6 inline-block rounded-full bg-violet-600 px-6 py-2.5 text-sm font-bold text-white hover:bg-violet-700">Kembali</a>
    </div>
</body>
</html>