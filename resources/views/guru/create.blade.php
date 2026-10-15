<x-app-layout>
    <x-slot name="header">Tambah Guru / Dosen</x-slot>

    <form method="POST" action="{{ route('guru.store') }}"
          class="max-w-2xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        @csrf
        @include('guru._form')

        <p class="mt-5 rounded-lg bg-slate-50 px-4 py-3 text-xs text-slate-600">
            Data guru dan akun login dibuat sekaligus. Password sementara dibuat otomatis oleh sistem setelah Anda menyimpan,
            dan hanya ditampilkan satu kali. Guru wajib menggantinya saat pertama login.
        </p>

        <div class="mt-6 flex items-center gap-3">
            <button type="submit" class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">Buat guru dan akun</button>
            <a href="{{ route('guru.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-700">Batal</a>
        </div>
    </form>
</x-app-layout>