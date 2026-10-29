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

    @if (session('error'))
        <div role="alert" class="mb-4 max-w-3xl rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700">
            {{ session('error') }}</div>
    @endif

    @if (count($kurang) > 0)
        <div class="max-w-3xl rounded-xl border border-amber-300 bg-amber-50 p-5 text-sm text-amber-800">
            <p class="font-semibold">Data berikut belum tersedia, jadi penugasan belum bisa dibuat:</p>
            <ul class="mt-2 list-inside list-disc">
                @foreach ($kurang as [$nama, $url])
                    <li>{{ $nama }} <a href="{{ $url }}" class="font-semibold underline">(buat
                            sekarang)</a></li>
                @endforeach
            </ul>
        </div>
    @else
        <form method="POST" action="{{ route('penugasan-mengajar.store') }}"
            class="max-w-3xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm" x-data="{
                ta: @js((string) old('tahun_ajaran_id', $taDipilih)),
                kelas: @js($kelasData),
                dipilih: @js($oldKelas),
                get tampil() { return this.kelas.filter(k => String(k.ta) === this.ta); }
            }">
            @csrf

            <div class="space-y-5">
                <div>
                    <label for="tahun_ajaran_id" class="block text-sm font-medium text-slate-700">Tahun ajaran</label>
                    <select id="tahun_ajaran_id" name="tahun_ajaran_id" required x-model="ta" @change="dipilih = []"
                        class="mt-1.5 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">Pilih tahun ajaran</option>
                        @foreach ($tahunAjarans as $t)
                            <option value="{{ $t->id }}">
                                {{ $t->nama }}{{ $t->is_active ? ' (aktif)' : ' (arsip)' }}</option>
                        @endforeach
                    </select>
                    @error('tahun_ajaran_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="guru_id" class="block text-sm font-medium text-slate-700">Guru / Dosen</label>
                        <select id="guru_id" name="guru_id" required
                            class="mt-1.5 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">Pilih guru</option>
                            @foreach ($guruList as $g)
                                <option value="{{ $g->id }}" @selected((string) old('guru_id') === (string) $g->id)>{{ $g->nama_lengkap }}
                                </option>
                            @endforeach
                        </select>
                        @error('guru_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="mata_pelajaran_id" class="block text-sm font-medium text-slate-700">Mata
                            pelajaran</label>
                        <select id="mata_pelajaran_id" name="mata_pelajaran_id" required
                            class="mt-1.5 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">Pilih mata pelajaran</option>
                            @foreach ($mapelList as $m)
                                <option value="{{ $m->id }}" @selected((string) old('mata_pelajaran_id') === (string) $m->id)>{{ $m->nama }}
                                    ({{ $m->kode }})</option>
                            @endforeach
                        </select>
                        @error('mata_pelajaran_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="block text-sm font-medium text-slate-700">Kelas</span>
                        <div class="flex gap-3 text-sm">
                            <button type="button" @click="dipilih = tampil.map(k => String(k.id))"
                                class="font-medium text-indigo-600 hover:text-indigo-800">Pilih semua</button>
                            <button type="button" @click="dipilih = []"
                                class="font-medium text-slate-500 hover:text-slate-700">Kosongkan</button>
                        </div>
                    </div>

                    <div
                        class="mt-1.5 max-h-72 divide-y divide-slate-100 overflow-y-auto rounded-lg border border-slate-200">
                        <template x-for="k in tampil" :key="k.id">
                            <label class="flex cursor-pointer items-center gap-3 px-4 py-2.5 text-sm hover:bg-slate-50">
                                <input type="checkbox" name="kelas_id[]" :value="k.id" x-model="dipilih"
                                    class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                <span class="font-medium text-slate-900" x-text="k.nama"></span>
                                <span class="text-xs text-slate-500" x-text="'tingkat ' + k.tingkat"></span>
                            </label>
                        </template>

                        <p x-show="ta === ''" class="px-4 py-6 text-sm text-slate-500">Pilih tahun ajaran dulu untuk
                            melihat daftar kelas.</p>
                        <p x-show="ta !== '' && tampil.length === 0" x-cloak class="px-4 py-6 text-sm text-slate-500">
                            Belum ada kelas aktif di tahun ajaran ini.</p>
                    </div>
                    @error('kelas_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    @error('kelas_id.*')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <ul class="mt-5 list-inside list-disc space-y-1 rounded-lg bg-slate-50 px-4 py-3 text-xs text-slate-600">
                <li>Satu penugasan dibuat untuk tiap kelas yang dicentang.</li>
                <li>Boleh ada lebih dari satu guru untuk mata pelajaran dan kelas yang sama.</li>
                <li>Kombinasi yang sudah ada dilewati. Kalau pernah dinonaktifkan, diaktifkan kembali.</li>
                <li>Jam dan ruang diatur nanti di menu Jadwal.</li>
            </ul>

            <div class="mt-6 flex items-center gap-3">
                <button type="submit"
                    class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">Simpan
                    penugasan</button>
                <a href="{{ route('penugasan-mengajar.index', ['ta' => $taDipilih]) }}"
                    class="text-sm font-medium text-slate-500 hover:text-slate-700">Batal</a>
            </div>
        </form>
    @endif
</x-app-layout>
