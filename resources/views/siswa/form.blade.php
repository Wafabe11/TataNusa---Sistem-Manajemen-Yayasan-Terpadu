@php
    $siswa = $siswa ?? null;
    $edit = $siswa !== null;
@endphp

<x-app-layout>
    <x-slot name="header">{{ $edit ? 'Ubah Siswa / Mahasiswa' : 'Tambah Siswa / Mahasiswa' }}</x-slot>

    <form method="POST" action="{{ $edit ? route('siswa.update', $siswa) : route('siswa.store') }}"
          class="max-w-2xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        @csrf
        @if ($edit) @method('PUT') @endif

        <div class="space-y-5">
            <div>
                <label for="nis_nim" class="block text-sm font-medium text-slate-700">NIS / NIM</label>
                <input id="nis_nim" name="nis_nim" type="text" value="{{ old('nis_nim', $siswa?->nis_nim) }}" required maxlength="50"
                       class="mt-1.5 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                @error('nis_nim') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="nama_lengkap" class="block text-sm font-medium text-slate-700">Nama lengkap</label>
                <input id="nama_lengkap" name="nama_lengkap" type="text" value="{{ old('nama_lengkap', $siswa?->nama_lengkap) }}" required maxlength="255"
                       class="mt-1.5 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                @error('nama_lengkap') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="jenis_kelamin" class="block text-sm font-medium text-slate-700">Jenis kelamin</label>
                <select id="jenis_kelamin" name="jenis_kelamin" required
                        class="mt-1.5 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:w-60">
                    <option value="">Pilih</option>
                    <option value="L" @selected(old('jenis_kelamin', $siswa?->jenis_kelamin) === 'L')>Laki-laki</option>
                    <option value="P" @selected(old('jenis_kelamin', $siswa?->jenis_kelamin) === 'P')>Perempuan</option>
                </select>
                @error('jenis_kelamin') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
        </div>

        <p class="mt-5 rounded-lg bg-slate-50 px-4 py-3 text-xs text-slate-600">
            Kelas siswa diatur lewat menu Kelas, lalu Anggota, karena kelas berbeda di tiap tahun ajaran.
        </p>

        <div class="mt-6 flex items-center gap-3">
            <button type="submit" class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">{{ $edit ? 'Simpan perubahan' : 'Simpan' }}</button>
            <a href="{{ route('siswa.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-700">Batal</a>
        </div>
    </form>
</x-app-layout>