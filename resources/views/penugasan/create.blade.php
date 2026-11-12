@php
    $kelasData = $kelasList
        ->map(
            fn($k) => [
                'id' => $k->id,
                'nama' => $k->nama,
                'tingkat' => $k->tingkat,
                'ta' => $k->tahun_ajaran_id,
            ],
        )
        ->values();

    $oldKelas = collect(old('kelas_id', []))->map(fn($v) => (string) $v)->values();

    $kurang = [];
    if ($tahunAjarans->isEmpty()) {
        $kurang[] = ['Tahun ajaran', route('tahun-ajaran.create')];
    }
    if ($guruList->isEmpty()) {
        $kurang[] = ['Guru aktif', route('guru.create')];
    }
    if ($mapelList->isEmpty()) {
        $kurang[] = ['Mata pelajaran aktif', route('mata-pelajaran.create')];
    }
    if ($kelasList->isEmpty()) {
        $kurang[] = ['Kelas aktif', route('kelas.create')];
    }
@endphp

<x-app-layout>
    <x-slot name="header">Tambah Penugasan Mengajar</x-slot>

    <x-flash />

    @if (count($kurang) > 0)
        <x-alert class="max-w-3xl">
            <p class="font-semibold">Data berikut belum tersedia, jadi penugasan belum bisa dibuat:</p>
            <ul class="mt-2 list-inside list-disc">
                @foreach ($kurang as [$nama, $url])
                    <li>{{ $nama }} <a href="{{ $url }}" class="font-semibold underline">(buat
                            sekarang)</a></li>
                @endforeach
            </ul>
        </x-alert>
    @else
        <form method="POST" action="{{ route('penugasan-mengajar.store') }}" class="max-w-3xl" x-data="{
            ta: @js((string) old('tahun_ajaran_id', $taDipilih)),
            kelas: @js($kelasData),
            dipilih: @js($oldKelas),
            get tampil() { return this.kelas.filter(k => String(k.ta) === this.ta); }
        }">
            @csrf

            <x-card>
                <div class="space-y-5">
                    <x-field name="tahun_ajaran_id" label="Tahun ajaran">
                        <x-select name="tahun_ajaran_id" required x-model="ta" @change="dipilih = []">
                            <option value="">Pilih tahun ajaran</option>
                            @foreach ($tahunAjarans as $t)
                                <option value="{{ $t->id }}">
                                    {{ $t->nama }}{{ $t->is_active ? ' (aktif)' : ' (arsip)' }}</option>
                            @endforeach
                        </x-select>
                    </x-field>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <x-field name="guru_id" label="Guru / Dosen">
                            <x-select name="guru_id" required>
                                <option value="">Pilih guru</option>
                                @foreach ($guruList as $g)
                                    <option value="{{ $g->id }}" @selected((string) old('guru_id') === (string) $g->id)>
                                        {{ $g->nama_lengkap }}</option>
                                @endforeach
                            </x-select>
                        </x-field>

                        <x-field name="mata_pelajaran_id" label="Mata pelajaran">
                            <x-select name="mata_pelajaran_id" required>
                                <option value="">Pilih mata pelajaran</option>
                                @foreach ($mapelList as $m)
                                    <option value="{{ $m->id }}" @selected((string) old('mata_pelajaran_id') === (string) $m->id)>{{ $m->nama }}
                                        ({{ $m->kode }})</option>
                                @endforeach
                            </x-select>
                        </x-field>
                    </div>

                    <fieldset>
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <legend class="text-sm font-medium text-ink">Kelas</legend>
                            <div class="flex gap-1">
                                <x-btn type="button" variant="ghost" size="sm"
                                    @click="dipilih = tampil.map(k => String(k.id))">Pilih semua</x-btn>
                                <x-btn type="button" variant="ghost" size="sm"
                                    @click="dipilih = []">Kosongkan</x-btn>
                            </div>
                        </div>

                        <div class="mt-1.5 max-h-72 divide-y divide-line overflow-y-auto rounded-xl border border-line">
                            <template x-for="k in tampil" :key="k.id">
                                <label
                                    class="flex min-h-[44px] cursor-pointer items-center gap-3 px-4 py-2 text-sm hover:bg-primary-50">
                                    <input type="checkbox" name="kelas_id[]" :value="k.id" x-model="dipilih"
                                        class="h-4 w-4 rounded border-primary-500 text-primary-800 focus:ring-primary-700">
                                    <span class="font-medium text-ink" x-text="k.nama"></span>
                                    <span class="text-xs text-ink-soft" x-text="'tingkat ' + k.tingkat"></span>
                                </label>
                            </template>

                            <p x-show="ta === ''" class="px-4 py-6 text-sm text-ink-soft">Pilih tahun ajaran dulu untuk
                                melihat daftar kelas.</p>
                            <p x-show="ta !== '' && tampil.length === 0" x-cloak
                                class="px-4 py-6 text-sm text-ink-soft">Belum ada kelas aktif di tahun ajaran ini.</p>
                        </div>

                        @error('kelas_id')
                            <p class="mt-1.5 text-sm text-red-700">{{ $message }}</p>
                        @enderror
                        @error('kelas_id.*')
                            <p class="mt-1.5 text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </fieldset>
                </div>

                <x-alert variant="info" class="mt-5">
                    <ul class="list-inside list-disc space-y-1">
                        <li>Satu penugasan dibuat untuk tiap kelas yang dicentang.</li>
                        <li>Boleh ada lebih dari satu guru untuk mata pelajaran dan kelas yang sama.</li>
                        <li>Kombinasi yang sudah ada dilewati. Kalau pernah dinonaktifkan, diaktifkan kembali.</li>
                        <li>Jam dan ruang diatur nanti di menu Jadwal.</li>
                    </ul>
                </x-alert>

                <div class="mt-6 flex flex-wrap items-center gap-3">
                    <x-btn type="submit">Simpan penugasan</x-btn>
                    <x-btn :href="route('penugasan-mengajar.index', ['ta' => $taDipilih])" variant="ghost">Batal</x-btn>
                </div>
            </x-card>
        </form>
    @endif
</x-app-layout>
