@php
    $kelas = $kelas ?? null;
    $edit = $kelas !== null;
@endphp

<x-app-layout>
    <x-slot name="header">{{ $edit ? 'Ubah Kelas' : 'Tambah Kelas' }}</x-slot>

    @if (!$edit && $tahunAjarans->isEmpty())
        <x-alert class="max-w-2xl">
            Belum ada tahun ajaran. Buat dulu di menu
            <a href="{{ route('tahun-ajaran.create') }}" class="font-semibold underline">Tahun Ajaran</a>.
        </x-alert>
    @else
        <form method="POST" action="{{ $edit ? route('kelas.update', $kelas) : route('kelas.store') }}" class="max-w-2xl">
            @csrf
            @if ($edit)
                @method('PUT')
            @endif

            <x-card>
                <div class="space-y-5">
                    @if ($edit)
                        <div>
                            <span id="label-ta" class="block text-sm font-medium text-ink">Tahun ajaran</span>
                            <p aria-labelledby="label-ta"
                                class="mt-1.5 rounded-xl bg-canvas px-3.5 py-2.5 text-sm text-ink">
                                {{ $kelas->tahunAjaran->nama }}
                                <span class="text-xs text-ink-soft">(tidak bisa diubah setelah kelas dibuat)</span>
                            </p>
                        </div>
                    @else
                        <x-field name="tahun_ajaran_id" label="Tahun ajaran">
                            <x-select name="tahun_ajaran_id" required>
                                <option value="">Pilih tahun ajaran</option>
                                @foreach ($tahunAjarans as $t)
                                    <option value="{{ $t->id }}" @selected((string) old('tahun_ajaran_id', $taDipilih) === (string) $t->id)>
                                        {{ $t->nama }}{{ $t->is_active ? ' (aktif)' : '' }}
                                    </option>
                                @endforeach
                            </x-select>
                        </x-field>
                    @endif

                    <div class="grid gap-5 sm:grid-cols-3">
                        <x-field name="nama" label="Nama kelas" class="sm:col-span-2">
                            <x-input name="nama" :value="$kelas?->nama" required maxlength="100"
                                placeholder="contoh: 7A, XII RPL 1, Akuntansi 2024-A" />
                        </x-field>

                        <x-field name="tingkat" label="Tingkat">
                            <x-input name="tingkat" :value="$kelas?->tingkat" required maxlength="20"
                                placeholder="7, 12, Semester 3" />
                        </x-field>
                    </div>

                    <x-field name="wali_kelas_id" label="Wali kelas" optional>
                        <x-select name="wali_kelas_id">
                            <option value="">Belum ditentukan</option>
                            @foreach ($guruList as $g)
                                <option value="{{ $g->id }}" @selected((string) old('wali_kelas_id', $kelas?->wali_kelas_id) === (string) $g->id)>{{ $g->nama_lengkap }}
                                </option>
                            @endforeach
                        </x-select>
                    </x-field>
                </div>

                <div class="mt-6 flex flex-wrap items-center gap-3">
                    <x-btn type="submit">{{ $edit ? 'Simpan perubahan' : 'Simpan' }}</x-btn>
                    <x-btn :href="route('kelas.index', ['ta' => $edit ? $kelas->tahun_ajaran_id : $taDipilih ?? null])" variant="ghost">Batal</x-btn>
                </div>
            </x-card>
        </form>
    @endif
</x-app-layout>
