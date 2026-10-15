@php
    $mapel = $mapel ?? null;
    $edit = $mapel !== null;
@endphp

<x-app-layout>
    <x-slot name="header">{{ $edit ? 'Ubah' : 'Tambah' }} {{ $universitas ? 'Mata Kuliah' : 'Mata Pelajaran' }}</x-slot>

    <form method="POST" action="{{ $edit ? route('mata-pelajaran.update', $mapel) : route('mata-pelajaran.store') }}"
          class="max-w-2xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        @csrf
        @if ($edit) @method('PUT') @endif

        <div class="space-y-5">
            <div class="grid gap-5 sm:grid-cols-3">
                <div>
                    <label for="kode" class="block text-sm font-medium text-slate-700">Kode</label>
                    <input id="kode" name="kode" type="text" value="{{ old('kode', $mapel?->kode) }}" required maxlength="20"
                           placeholder="contoh: MAT-7"
                           class="mt-1.5 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @error('kode') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="nama" class="block text-sm font-medium text-slate-700">Nama</label>
                    <input id="nama" name="nama" type="text" value="{{ old('nama', $mapel?->nama) }}" required maxlength="255"
                           placeholder="contoh: Matematika"
                           class="mt-1.5 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @error('nama') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            @if ($universitas)
                <div>
                    <label for="sks" class="block text-sm font-medium text-slate-700">SKS</label>
                    <input id="sks" name="sks" type="number" min="1" max="12" value="{{ old('sks', $mapel?->sks) }}" required
                           class="mt-1.5 block w-40 rounded-lg border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <p class="mt-1 text-xs text-slate-500">Unit ini berjenjang Universitas, jadi beban dihitung dalam SKS.</p>
                    @error('sks') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            @else
                <div>
                    <label for="jam_per_minggu" class="block text-sm font-medium text-slate-700">Jam per minggu</label>
                    <input id="jam_per_minggu" name="jam_per_minggu" type="number" min="1" max="40" value="{{ old('jam_per_minggu', $mapel?->jam_per_minggu) }}" required
                           class="mt-1.5 block w-40 rounded-lg border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <p class="mt-1 text-xs text-slate-500">Jumlah jam pelajaran per minggu untuk mata pelajaran ini.</p>
                    @error('jam_per_minggu') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            @endif
        </div>

        <div class="mt-6 flex items-center gap-3">
            <button type="submit" class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">{{ $edit ? 'Simpan perubahan' : 'Simpan' }}</button>
            <a href="{{ route('mata-pelajaran.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-700">Batal</a>
        </div>
    </form>
</x-app-layout>