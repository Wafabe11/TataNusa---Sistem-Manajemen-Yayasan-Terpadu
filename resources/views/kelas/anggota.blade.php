@php
    $readOnly = auth()->user()->isUnitReadOnly();
    $ta = $kelas->tahunAjaran;
    $tgl = fn ($d) => \Carbon\Carbon::parse($d)->translatedFormat('d M Y');
@endphp

<x-app-layout>
    <x-slot name="header">Anggota Kelas {{ $kelas->nama }}</x-slot>

    @if (session('status'))
        <div role="status" class="mb-4 rounded-xl bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('status') }}</div>
    @endif

    @if (session('error'))
        <div role="alert" class="mb-4 rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700">{{ session('error') }}</div>
    @endif

    @if ($errors->any())
        <div role="alert" class="mb-4 rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</div>
    @endif

    <a href="{{ route('kelas.index', ['ta' => $kelas->tahun_ajaran_id]) }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-800">&larr; Kembali ke daftar kelas</a>

    <dl class="mb-6 mt-4 grid gap-4 rounded-xl border border-slate-200 bg-white p-5 text-sm shadow-sm sm:grid-cols-4">
        <div><dt class="text-slate-500">Tahun ajaran</dt><dd class="font-medium text-slate-900">{{ $ta->nama }}</dd></div>
        <div><dt class="text-slate-500">Tingkat</dt><dd class="font-medium text-slate-900">{{ $kelas->tingkat }}</dd></div>
        <div><dt class="text-slate-500">Wali kelas</dt><dd class="font-medium text-slate-900">{{ $kelas->waliKelas?->nama_lengkap ?? '-' }}</dd></div>
        <div><dt class="text-slate-500">Anggota saat ini</dt><dd class="font-medium text-slate-900">{{ $anggota->count() }}</dd></div>
    </dl>

    {{-- Anggota saat ini --}}
    <div class="mb-6 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-5 py-4"><h2 class="font-semibold text-slate-900">Anggota saat ini</h2></div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-left text-slate-500">
                    <tr>
                        <th class="px-5 py-3 font-medium">No</th>
                        <th class="px-5 py-3 font-medium">NIS / NIM</th>
                        <th class="px-5 py-3 font-medium">Nama</th>
                        <th class="px-5 py-3 font-medium">L/P</th>
                        <th class="px-5 py-3 font-medium">Sejak</th>
                        @unless ($readOnly)
                            <th class="px-5 py-3 text-right font-medium">Aksi</th>
                        @endunless
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($anggota as $s)
                        @php
                            $defAkhir = \Carbon\Carbon::today()
                                ->max(\Carbon\Carbon::parse($s->pivot->tanggal_mulai))
                                ->min($ta->tanggal_selesai->copy())
                                ->toDateString();
                            $bisaBatal = \Carbon\Carbon::parse($s->pivot->created_at)->isToday();
                        @endphp
                        <tr class="{{ $s->is_active ? '' : 'bg-slate-50 text-slate-400' }}">
                            <td class="px-5 py-3">{{ $loop->iteration }}</td>
                            <td class="px-5 py-3 font-mono">{{ $s->nis_nim }}</td>
                            <td class="px-5 py-3 font-medium {{ $s->is_active ? 'text-slate-900' : '' }}">
                                {{ $s->nama_lengkap }}
                                @unless ($s->is_active)
                                    <span class="ml-1 rounded-full bg-slate-200 px-2 py-0.5 text-xs text-slate-600">nonaktif</span>
                                @endunless
                            </td>
                            <td class="px-5 py-3">{{ $s->jenis_kelamin }}</td>
                            <td class="whitespace-nowrap px-5 py-3">{{ $tgl($s->pivot->tanggal_mulai) }}</td>
                            @unless ($readOnly)
                                <td class="whitespace-nowrap px-5 py-3 text-right">
                                    <form method="POST" action="{{ route('kelas.anggota.akhiri', [$kelas, $s->pivot->id]) }}" class="inline-flex items-center gap-2"
                                          onsubmit="return confirm(@js('Keluarkan ' . $s->nama_lengkap . ' dari kelas ' . $kelas->nama . ' dengan hari terakhir sesuai tanggal yang dipilih?'))">
                                        @csrf
                                        @method('PATCH')
                                        <input type="date" name="tanggal_berakhir" value="{{ $defAkhir }}"
                                               min="{{ \Carbon\Carbon::parse($s->pivot->tanggal_mulai)->toDateString() }}"
                                               max="{{ $ta->tanggal_selesai->toDateString() }}"
                                               title="Hari terakhir siswa tercatat di kelas ini"
                                               class="rounded-lg border-slate-300 py-1 text-xs shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <button type="submit" class="font-medium text-red-600 hover:text-red-800">Keluarkan</button>
                                    </form>

                                    @if ($bisaBatal)
                                        <form method="POST" action="{{ route('kelas.anggota.batal', [$kelas, $s->pivot->id]) }}" class="ml-3 inline"
                                              onsubmit="return confirm(@js('Batalkan entri ' . $s->nama_lengkap . '? Entri dihapus tanpa riwayat. Hanya untuk salah input.'))">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="font-medium text-slate-500 hover:text-slate-700">Batalkan</button>
                                        </form>
                                    @endif
                                </td>
                            @endunless
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $readOnly ? 5 : 6 }}" class="px-5 py-8 text-center text-slate-500">Belum ada anggota di kelas ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @unless ($readOnly)
            <p class="border-t border-slate-100 bg-slate-50 px-5 py-3 text-xs text-slate-500">
                Tanggal di kolom Aksi adalah <strong>hari terakhir</strong> siswa tercatat di kelas ini.
                Untuk pindah kelas: keluarkan dari kelas lama, lalu tambahkan ke kelas baru dengan tanggal mulai sehari setelahnya.
                "Batalkan" hanya muncul pada hari entri dibuat, untuk salah input.
            </p>
        @endunless
    </div>

    {{-- Riwayat --}}
    @if ($riwayat->isNotEmpty())
        <div class="mb-6 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 px-5 py-4">
                <h2 class="font-semibold text-slate-900">Riwayat anggota</h2>
                <p class="mt-1 text-xs text-slate-500">Siswa yang sudah keluar dari kelas ini. Tetap tersimpan agar rekap kelas pada periode lalu tetap benar.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50 text-left text-slate-500">
                        <tr>
                            <th class="px-5 py-3 font-medium">NIS / NIM</th>
                            <th class="px-5 py-3 font-medium">Nama</th>
                            <th class="px-5 py-3 font-medium">Mulai</th>
                            <th class="px-5 py-3 font-medium">Hari terakhir</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-600">
                        @foreach ($riwayat as $s)
                            <tr>
                                <td class="px-5 py-3 font-mono">{{ $s->nis_nim }}</td>
                                <td class="px-5 py-3">{{ $s->nama_lengkap }}</td>
                                <td class="whitespace-nowrap px-5 py-3">{{ $tgl($s->pivot->tanggal_mulai) }}</td>
                                <td class="whitespace-nowrap px-5 py-3">{{ $tgl($s->pivot->tanggal_berakhir) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    {{-- Tambah anggota --}}
    @unless ($readOnly)
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 px-5 py-4">
                <h2 class="font-semibold text-slate-900">Tambah anggota</h2>
                <p class="mt-1 text-xs text-slate-500">Hanya siswa aktif yang belum menjadi anggota kelas mana pun di tahun ajaran {{ $ta->nama }}.</p>
            </div>

            @if (! $kelas->is_active)
                <p class="px-5 py-6 text-sm text-amber-700">Kelas ini nonaktif dan tidak bisa menerima anggota baru.</p>
            @elseif ($kandidat->isEmpty())
                <p class="px-5 py-6 text-sm text-slate-500">
                    Tidak ada siswa yang tersedia. Tambahkan siswa baru di menu
                    <a href="{{ route('siswa.create') }}" class="font-medium text-indigo-600 underline">Siswa</a>,
                    atau keluarkan siswa dari kelas lain terlebih dahulu.
                </p>
            @else
                <form method="POST" action="{{ route('kelas.anggota.store', $kelas) }}"
                      x-data="{ q: '', cocok(t) { return this.q === '' || t.includes(this.q.toLowerCase()); } }" class="p-5">
                    @csrf

                    <div class="mb-4">
                        <label for="tanggal_mulai" class="block text-sm font-medium text-slate-700">Tanggal mulai</label>
                        <input id="tanggal_mulai" name="tanggal_mulai" type="date" required
                               value="{{ old('tanggal_mulai', $defaultMulai) }}"
                               min="{{ $ta->tanggal_mulai->toDateString() }}" max="{{ $ta->tanggal_selesai->toDateString() }}"
                               class="mt-1.5 rounded-lg border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <p class="mt-1 text-xs text-slate-500">Hari pertama siswa tercatat di kelas ini. Harus di dalam rentang tahun ajaran.</p>
                    </div>

                    <div class="mb-3 flex flex-wrap items-center gap-3">
                        <input type="search" x-model="q" placeholder="Cari nama atau NIS/NIM"
                               class="w-64 rounded-lg border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <button type="button"
                                @click="$root.querySelectorAll('[data-row]').forEach(r => { if (r.style.display !== 'none') r.querySelector('input[type=checkbox]').checked = true })"
                                class="rounded-lg border border-slate-300 px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Pilih semua yang tampil</button>
                        <button type="button"
                                @click="$root.querySelectorAll('input[type=checkbox]').forEach(c => c.checked = false)"
                                class="text-sm font-medium text-slate-500 hover:text-slate-700">Kosongkan pilihan</button>
                    </div>

                    <div class="max-h-96 divide-y divide-slate-100 overflow-y-auto rounded-lg border border-slate-200">
                        @foreach ($kandidat as $s)
                            <label data-row data-teks="{{ \Illuminate\Support\Str::lower($s->nama_lengkap . ' ' . $s->nis_nim) }}"
                                   x-show="cocok($el.dataset.teks)"
                                   class="flex cursor-pointer items-center gap-3 px-4 py-2.5 text-sm hover:bg-slate-50">
                                <input type="checkbox" name="siswa_id[]" value="{{ $s->id }}"
                                       class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                <span class="font-medium text-slate-900">{{ $s->nama_lengkap }}</span>
                                <span class="font-mono text-xs text-slate-500">{{ $s->nis_nim }}</span>
                                <span class="ml-auto text-xs text-slate-400">{{ $s->jenis_kelamin }}</span>
                            </label>
                        @endforeach
                    </div>

                    <button type="submit" class="mt-4 rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">
                        Tambahkan yang dipilih
                    </button>
                </form>
            @endif
        </div>
    @endunless
</x-app-layout>