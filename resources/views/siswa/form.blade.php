@php
    $siswa = $siswa ?? null;
    $edit = $siswa !== null;
@endphp

<x-app-layout>
    <x-slot name="header">{{ $edit ? 'Ubah Siswa / Mahasiswa' : 'Tambah Siswa / Mahasiswa' }}</x-slot>

    <form method="POST" action="{{ $edit ? route('siswa.update', $siswa) : route('siswa.store') }}" class="max-w-2xl">
        @csrf
        @if ($edit)
            @method('PUT')
        @endif

        <x-card>
            <div class="space-y-5">
                <x-field name="nis_nim" label="NIS / NIM">
                    <x-input name="nis_nim" :value="$siswa?->nis_nim" required maxlength="50" />
                </x-field>

                <x-field name="nama_lengkap" label="Nama lengkap">
                    <x-input name="nama_lengkap" :value="$siswa?->nama_lengkap" required maxlength="255" />
                </x-field>

                <x-field name="jenis_kelamin" label="Jenis kelamin">
                    <x-select name="jenis_kelamin" required class="sm:w-60">
                        <option value="">Pilih</option>
                        <option value="L" @selected(old('jenis_kelamin', $siswa?->jenis_kelamin) === 'L')>Laki-laki</option>
                        <option value="P" @selected(old('jenis_kelamin', $siswa?->jenis_kelamin) === 'P')>Perempuan</option>
                    </x-select>
                </x-field>
            </div>

            <x-alert variant="info" class="mt-5">
                Kelas siswa diatur lewat menu Kelas, lalu Anggota, karena kelas berbeda di tiap tahun ajaran.
            </x-alert>

            <div class="mt-6 flex flex-wrap items-center gap-3">
                <x-btn type="submit">{{ $edit ? 'Simpan perubahan' : 'Simpan' }}</x-btn>
                <x-btn :href="route('siswa.index')" variant="ghost">Batal</x-btn>
            </div>
        </x-card>
    </form>
</x-app-layout>
