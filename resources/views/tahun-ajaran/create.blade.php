<x-app-layout>
    <x-slot name="header">Tambah Tahun Ajaran</x-slot>

    <form method="POST" action="{{ route('tahun-ajaran.store') }}" class="max-w-2xl">
        @csrf
        <x-card>
            @include('tahun-ajaran._form')

            <x-alert variant="info" class="mt-5">
                Tahun ajaran baru dibuat dengan status Arsip. Setelah disimpan, klik "Aktifkan" di daftar untuk
                menjadikannya tahun ajaran berjalan.
            </x-alert>

            <div class="mt-6 flex flex-wrap items-center gap-3">
                <x-btn type="submit">Simpan</x-btn>
                <x-btn :href="route('tahun-ajaran.index')" variant="ghost">Batal</x-btn>
            </div>
        </x-card>
    </form>
</x-app-layout>
