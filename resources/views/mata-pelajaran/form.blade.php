@php
    $mapel = $mapel ?? null;
    $edit = $mapel !== null;
    $sebutan = $universitas ? 'Mata Kuliah' : 'Mata Pelajaran';
@endphp

<x-app-layout>
    <x-slot name="header">{{ $edit ? 'Ubah' : 'Tambah' }} {{ $sebutan }}</x-slot>

    <form method="POST" action="{{ $edit ? route('mata-pelajaran.update', $mapel) : route('mata-pelajaran.store') }}"
        class="max-w-2xl">
        @csrf
        @if ($edit)
            @method('PUT')
        @endif

        <x-card>
            <div class="space-y-5">
                <div class="grid gap-5 sm:grid-cols-3">
                    <x-field name="kode" label="Kode">
                        <x-input name="kode" :value="$mapel?->kode" required maxlength="20" placeholder="contoh: MAT-7" />
                    </x-field>

                    <x-field name="nama" label="Nama" class="sm:col-span-2">
                        <x-input name="nama" :value="$mapel?->nama" required maxlength="255"
                            placeholder="contoh: Matematika" />
                    </x-field>
                </div>

                @if ($universitas)
                    <x-field name="sks" label="SKS"
                        hint="Unit ini berjenjang Universitas, jadi beban dihitung dalam SKS.">
                        <x-input name="sks" type="number" :value="$mapel?->sks" min="1" max="12" required
                            inputmode="numeric" class="sm:w-40" />
                    </x-field>
                @else
                    <x-field name="jam_per_minggu" label="Jam per minggu"
                        hint="Jumlah jam pelajaran per minggu untuk mata pelajaran ini.">
                        <x-input name="jam_per_minggu" type="number" :value="$mapel?->jam_per_minggu" min="1" max="40"
                            required inputmode="numeric" class="sm:w-40" />
                    </x-field>
                @endif
            </div>

            <div class="mt-6 flex flex-wrap items-center gap-3">
                <x-btn type="submit">{{ $edit ? 'Simpan perubahan' : 'Simpan' }}</x-btn>
                <x-btn :href="route('mata-pelajaran.index')" variant="ghost">Batal</x-btn>
            </div>
        </x-card>
    </form>
</x-app-layout>
