<x-app-layout>
    <x-slot name="header">Tambah Tahun Ajaran</x-slot>

    <form method="POST" action="{{ route('tahun-ajaran.store') }}"
          class="max-w-2xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        @csrf
        @include('tahun-ajaran._form')

        <p class="mt-5 rounded-lg bg-slate-50 px-4 py-3 text-xs text-slate-600">
            Tahun ajaran baru dibuat dengan status Arsip. Setelah disimpan, klik "Aktifkan" di daftar untuk menjadikannya tahun ajaran berjalan.
        </p>

        <div class="mt-6 flex items-center gap-3">
            <button type="submit" class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">Simpan</button>
            <a href="{{ route('tahun-ajaran.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-700">Batal</a>
        </div>
    </form>
</x-app-layout>