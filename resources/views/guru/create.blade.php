<x-app-layout>
    <x-slot name="header">Tambah Guru / Dosen</x-slot>

    <form method="POST" action="{{ route('guru.store') }}" class="max-w-2xl">
        @csrf
        <x-card>
            @include('guru._form')

            <x-alert variant="info" class="mt-5">
                Data guru dan akun login dibuat sekaligus. Password sementara dibuat otomatis oleh sistem setelah Anda
                menyimpan,
                dan hanya ditampilkan satu kali. Guru wajib menggantinya saat pertama login.
            </x-alert>

            <div class="mt-6 flex flex-wrap items-center gap-3">
                <x-btn type="submit">Buat guru dan akun</x-btn>
                <x-btn :href="route('guru.index')" variant="ghost">Batal</x-btn>
            </div>
        </x-card>
    </form>
</x-app-layout>
