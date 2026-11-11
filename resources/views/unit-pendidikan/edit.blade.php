<x-app-layout>
    <x-slot name="header">Ubah Unit Pendidikan</x-slot>

    <form method="POST" action="{{ route('unit-pendidikan.update', $unit) }}" class="max-w-2xl">
        @csrf
        @method('PUT')
        <x-card>
            @include('unit-pendidikan._form', ['unit' => $unit])

            <div class="mt-6 flex flex-wrap items-center gap-3">
                <x-btn type="submit">Simpan perubahan</x-btn>
                <x-btn :href="route('unit-pendidikan.index')" variant="ghost">Batal</x-btn>
            </div>
        </x-card>
    </form>
</x-app-layout>
