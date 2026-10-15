@php
    $ruang = $ruang ?? null;
    $edit = $ruang !== null;
@endphp

<x-app-layout>
    <x-slot name="header">{{ $edit ? 'Ubah Ruang' : 'Tambah Ruang' }}</x-slot>

    <form method="POST" action="{{ $edit ? route('ruang.update', $ruang) : route('ruang.store') }}"
          class="max-w-2xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        @csrf
        @if ($edit) @method('PUT') @endif

        <div class="space-y-5">
            <div>
                <label for="nama_kode" class="block text-sm font-medium text-slate-700">Nama / kode ruang</label>
                <input id="nama_kode" name="nama_kode" type="text" value="{{ old('nama_kode', $ruang?->nama_kode) }}" required maxlength="100"
                       placeholder="contoh: R-101 atau Lab Komputer 1"
                       class="mt-1.5 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                @error('nama_kode') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="gedung" class="block text-sm font-medium text-slate-700">Gedung <span class="font-normal text-slate-400">(opsional)</span></label>
                    <input id="gedung" name="gedung" type="text" value="{{ old('gedung', $ruang?->gedung) }}" maxlength="100"
                           class="mt-1.5 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @error('gedung') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="kapasitas" class="block text-sm font-medium text-slate-700">Kapasitas <span class="font-normal text-slate-400">(opsional)</span></label>
                    <input id="kapasitas" name="kapasitas" type="number" min="1" max="10000" value="{{ old('kapasitas', $ruang?->kapasitas) }}"
                           class="mt-1.5 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @error('kapasitas') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <div class="mt-6 flex items-center gap-3">
            <button type="submit" class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">{{ $edit ? 'Simpan perubahan' : 'Simpan' }}</button>
            <a href="{{ route('ruang.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-700">Batal</a>
        </div>
    </form>
</x-app-layout>