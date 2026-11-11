<x-app-layout>
    <x-slot name="header">Ubah Data Guru / Dosen</x-slot>

    <form method="POST" action="{{ route('guru.update', $guru) }}" class="max-w-2xl">
        @csrf
        @method('PUT')
        <x-card>
            @include('guru._form', ['guru' => $guru])

            <x-alert variant="info" class="mt-5">
                Untuk mengganti password, gunakan tombol "Reset password" di daftar guru.
            </x-alert>

            <div class="mt-6 flex flex-wrap items-center gap-3">
                <x-btn type="submit">Simpan perubahan</x-btn>
                <x-btn :href="route('guru.index')" variant="ghost">Batal</x-btn>
            </div>
        </x-card>
    </form>
</x-app-layout>
