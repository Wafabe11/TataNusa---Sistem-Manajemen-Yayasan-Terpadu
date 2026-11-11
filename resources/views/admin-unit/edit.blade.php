<x-app-layout>
    <x-slot name="header">Ubah Akun Admin Unit</x-slot>

    <form method="POST" action="{{ route('admin-unit.update', $admin) }}" class="max-w-2xl">
        @csrf
        @method('PUT')
        <x-card>
            @include('admin-unit._form', ['admin' => $admin])

            <x-alert variant="info" class="mt-5">
                Untuk mengganti password, gunakan tombol "Reset password" di daftar akun.
            </x-alert>

            <div class="mt-6 flex flex-wrap items-center gap-3">
                <x-btn type="submit">Simpan perubahan</x-btn>
                <x-btn :href="route('admin-unit.index')" variant="ghost">Batal</x-btn>
            </div>
        </x-card>
    </form>
</x-app-layout>
