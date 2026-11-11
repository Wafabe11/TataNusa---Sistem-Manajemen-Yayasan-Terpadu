@php
    $ruang = $ruang ?? null;
    $edit = $ruang !== null;
@endphp

<x-app-layout>
    <x-slot name="header">{{ $edit ? 'Ubah Ruang' : 'Tambah Ruang' }}</x-slot>

    <form method="POST" action="{{ $edit ? route('ruang.update', $ruang) : route('ruang.store') }}" class="max-w-2xl">
        @csrf
        @if ($edit)
            @method('PUT')
        @endif

        <x-card>
            <div class="space-y-5">
                <x-field name="nama_kode" label="Nama / kode ruang">
                    <x-input name="nama_kode" :value="$ruang?->nama_kode" required maxlength="100"
                        placeholder="contoh: R-101 atau Lab Komputer 1" />
                </x-field>

                <div class="grid gap-5 sm:grid-cols-2">
                    <x-field name="gedung" label="Gedung" optional>
                        <x-input name="gedung" :value="$ruang?->gedung" maxlength="100" />
                    </x-field>

                    <x-field name="kapasitas" label="Kapasitas" optional>
                        <x-input name="kapasitas" type="number" :value="$ruang?->kapasitas" min="1" max="10000"
                            inputmode="numeric" />
                    </x-field>
                </div>
            </div>

            <div class="mt-6 flex flex-wrap items-center gap-3">
                <x-btn type="submit">{{ $edit ? 'Simpan perubahan' : 'Simpan' }}</x-btn>
                <x-btn :href="route('ruang.index')" variant="ghost">Batal</x-btn>
            </div>
        </x-card>
    </form>
</x-app-layout>
