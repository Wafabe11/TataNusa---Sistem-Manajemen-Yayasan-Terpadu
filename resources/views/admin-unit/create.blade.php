<x-app-layout>
    <x-slot name="header">Tambah Akun Admin Unit</x-slot>

    @if ($units->isEmpty())
        <x-alert class="max-w-2xl">
            Belum ada unit pendidikan yang aktif. Buat unit terlebih dahulu di menu
            <a href="{{ route('unit-pendidikan.create') }}" class="font-semibold underline">Unit Pendidikan</a>.
        </x-alert>
    @else
        <form method="POST" action="{{ route('admin-unit.store') }}" class="max-w-2xl">
            @csrf
            <x-card>
                @include('admin-unit._form')

                <x-alert variant="info" class="mt-5">
                    Password sementara dibuat otomatis oleh sistem setelah Anda menyimpan, dan hanya ditampilkan satu
                    kali.
                    Pemilik akun wajib menggantinya saat pertama login.
                </x-alert>

                <div class="mt-6 flex flex-wrap items-center gap-3">
                    <x-btn type="submit">Buat akun</x-btn>
                    <x-btn :href="route('admin-unit.index')" variant="ghost">Batal</x-btn>
                </div>
            </x-card>
        </form>
    @endif
</x-app-layout>
