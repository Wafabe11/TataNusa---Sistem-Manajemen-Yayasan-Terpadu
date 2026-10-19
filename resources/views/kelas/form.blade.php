@php
    $kelas = $kelas ?? null;
    $edit = $kelas !== null;
@endphp

<x-app-layout>
    <x-slot name="header">{{ $edit ? 'Ubah Kelas' : 'Tambah Kelas' }}</x-slot>

    @if (! $edit && $tahunAjarans->isEmpty())
        <div class="max-w-2xl rounded-xl border border-amber-300 bg-amber-50 p-5 text-sm text-amber-800">
            Belum ada tahun ajaran. Buat dulu di menu
            <a href="{{ route('tahun-ajaran.create') }}" class="font-semibold underline">Tahun Ajaran</a>.
        </div>
    @else
        <form method="POST" action="{{ $edit ? route('kelas.update', $kelas) : route('kelas.store') }}"
              class="max-w-2xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            @csrf
            @if ($edit) @method('PUT') @endif

            <div class="space-y-5">
                <div>
                    <label for="tahun_ajaran_id" class="block text-sm font-medium text-slate-700">Tahun ajaran</label>
                    @if ($edit)
                        <p class="mt-1.5 rounded-lg bg-slate-50 px-3.5 py-2.5 text-sm text-slate-700">
                            {{ $kelas->tahunAjaran->nama }}
                            <span class="text-xs text-slate-500">(tidak bisa diubah setelah kelas dibuat)</span>
                        </p>
                    @else
                        <select id="tahun_ajaran_id" name="tahun_ajaran_id" required
                                class="mt-1.5 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">Pilih tahun ajaran</option>
                            @foreach ($tahunAjarans as $t)
                                <option value="{{ $t->id }}" @selected((string) old('tahun_ajaran_id', $taDipilih) === (string) $t->id)>
                                    {{ $t->nama }}{{ $t->is_active ? ' (aktif)' : '' }}
                                </option>
                            @endforeach
                        </select>
                        @error('tahun_ajaran_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    @endif
                </div>

                <div class="grid gap-5 sm:grid-cols-3">
                    <div class="sm:col-span-2">
                        <label for="nama" class="block text-sm font-medium text-slate-700">Nama kelas</label>
                        <input id="nama" name="nama" type="text" value="{{ old('nama', $kelas?->nama) }}" required maxlength="100"
                               placeholder="contoh: 7A, XII RPL 1, Akuntansi 2024-A"
                               class="mt-1.5 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @error('nama') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="tingkat" class="block text-sm font-medium text-slate-700">Tingkat</label>
                        <input id="tingkat" name="tingkat" type="text" value="{{ old('tingkat', $kelas?->tingkat) }}" required maxlength="20"
                               placeholder="7, 12, Semester 3"
                               class="mt-1.5 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @error('tingkat') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label for="wali_kelas_id" class="block text-sm font-medium text-slate-700">Wali kelas <span class="font-normal text-slate-400">(opsional)</span></label>
                    <select id="wali_kelas_id" name="wali_kelas_id"
                            class="mt-1.5 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">Belum ditentukan</option>
                        @foreach ($guruList as $g)
                            <option value="{{ $g->id }}" @selected((string) old('wali_kelas_id', $kelas?->wali_kelas_id) === (string) $g->id)>{{ $g->nama_lengkap }}</option>
                        @endforeach
                    </select>
                    @error('wali_kelas_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="mt-6 flex items-center gap-3">
                <button type="submit" class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">{{ $edit ? 'Simpan perubahan' : 'Simpan' }}</button>
                <a href="{{ route('kelas.index', ['ta' => $edit ? $kelas->tahun_ajaran_id : ($taDipilih ?? null)]) }}" class="text-sm font-medium text-slate-500 hover:text-slate-700">Batal</a>
            </div>
        </form>
    @endif
</x-app-layout>