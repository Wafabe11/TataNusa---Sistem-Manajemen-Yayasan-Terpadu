@php
    $readOnly = auth()->user()->isUnitReadOnly();
    $ta = $kelas->tahunAjaran;
    $tgl = fn($d) => \Carbon\Carbon::parse($d)->translatedFormat('d M Y');
@endphp

<x-app-layout>
    <x-slot name="header">Anggota Kelas {{ $kelas->nama }}</x-slot>

    <x-flash />

    @if ($errors->any())
        <x-alert variant="danger" class="mb-4">{{ $errors->first() }}</x-alert>
    @endif

    <a href="{{ route('kelas.index', ['ta' => $kelas->tahun_ajaran_id]) }}"
        class="inline-flex min-h-[44px] items-center gap-1 text-sm font-medium text-primary-800 hover:underline">
        <x-heroicon-o-arrow-left class="h-4 w-4" /> Kembali ke daftar kelas
    </a>

    <x-card class="mb-6 mt-2">
        <dl class="grid gap-4 text-sm sm:grid-cols-4">
            <div>
                <dt class="text-ink-soft">Tahun ajaran</dt>
                <dd class="font-medium text-ink">{{ $ta->nama }}</dd>
            </div>
            <div>
                <dt class="text-ink-soft">Tingkat</dt>
                <dd class="font-medium text-ink">{{ $kelas->tingkat }}</dd>
            </div>
            <div>
                <dt class="text-ink-soft">Wali kelas</dt>
                <dd class="font-medium text-ink">{{ $kelas->waliKelas?->nama_lengkap ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-ink-soft">Anggota saat ini</dt>
                <dd class="font-medium text-ink">{{ $anggota->count() }}</dd>
            </div>
        </dl>
    </x-card>

    <section aria-labelledby="judul-anggota" class="mb-6">
        <h2 id="judul-anggota" class="mb-3 text-base font-semibold text-ink">Anggota saat ini</h2>

        <x-data-table caption="Anggota kelas saat ini">
            <x-slot name="head">
                <x-th>No</x-th>
                <x-th>NIS / NIM</x-th>
                <x-th>Nama</x-th>
                <x-th>L/P</x-th>
                <x-th>Sejak</x-th>
                @unless ($readOnly)
                    <x-th right>Aksi</x-th>
                @endunless
            </x-slot>

            @forelse ($anggota as $s)
                @php
                    $mulaiMasuk = \Carbon\Carbon::parse($s->pivot->tanggal_mulai);
                    $defAkhir = \Carbon\Carbon::today()
                        ->max($mulaiMasuk)
                        ->min($ta->tanggal_selesai->copy())
                        ->toDateString();
                    $bisaBatal = \Carbon\Carbon::parse($s->pivot->created_at)->isToday();
                @endphp
                <tr class="{{ $s->is_active ? '' : 'bg-canvas text-ink-soft' }}">
                    <x-td>{{ $loop->iteration }}</x-td>
                    <x-td class="font-mono">{{ $s->nis_nim }}</x-td>
                    <x-td class="font-medium {{ $s->is_active ? 'text-ink' : '' }}">
                        {{ $s->nama_lengkap }}
                        @unless ($s->is_active)
                            <x-badge class="ml-1">nonaktif</x-badge>
                        @endunless
                    </x-td>
                    <x-td>{{ $s->jenis_kelamin }}</x-td>
                    <x-td class="whitespace-nowrap">{{ $tgl($s->pivot->tanggal_mulai) }}</x-td>
                    @unless ($readOnly)
                        <x-td>
                            <div class="flex flex-wrap items-center justify-end gap-2">
                                <x-action-form method="PATCH" :block="true" :action="route('kelas.anggota.akhiri', [$kelas, $s->pivot->id])"
                                    confirm-title="Keluarkan dari kelas?" :confirm-message="'Keluarkan ' .
                                        $s->nama_lengkap .
                                        ' dari kelas ' .
                                        $kelas->nama .
                                        ' dengan hari terakhir {nilai}? Riwayat keanggotaan tetap tersimpan.'" confirm-label="Keluarkan"
                                    confirm-field="tanggal_berakhir" class="flex flex-wrap items-center gap-2">
                                    <label class="flex items-center gap-2 text-xs text-ink-soft">
                                        Hari terakhir
                                        <input type="date" name="tanggal_berakhir" value="{{ $defAkhir }}" required
                                            min="{{ $mulaiMasuk->toDateString() }}"
                                            max="{{ $ta->tanggal_selesai->toDateString() }}"
                                            class="rounded-xl border-primary-500 bg-white py-1.5 text-xs text-ink focus:border-primary-700 focus:ring-1 focus:ring-primary-700">
                                    </label>
                                    <x-btn type="submit" size="sm" variant="ghost-danger">Keluarkan</x-btn>
                                </x-action-form>

                                @if ($bisaBatal)
                                    <x-action-form method="DELETE" :action="route('kelas.anggota.batal', [$kelas, $s->pivot->id])" confirm-title="Batalkan entri?"
                                        :confirm-message="'Entri ' .
                                            $s->nama_lengkap .
                                            ' dihapus tanpa riwayat. Hanya untuk salah input.'" confirm-label="Batalkan entri" :danger="true">
                                        <x-btn type="submit" size="sm" variant="ghost">Batalkan</x-btn>
                                    </x-action-form>
                                @endif
                            </div>
                        </x-td>
                    @endunless
                </tr>
            @empty
                <x-empty-row :cols="$readOnly ? 5 : 6">Belum ada anggota di kelas ini.</x-empty-row>
            @endforelse
        </x-data-table>

        @unless ($readOnly)
            <p class="mt-3 text-xs text-ink-soft">
                Tanggal di kolom Aksi adalah <strong>hari terakhir</strong> siswa tercatat di kelas ini.
                Untuk pindah kelas: keluarkan dari kelas lama, lalu tambahkan ke kelas baru dengan tanggal mulai sehari
                setelahnya.
                "Batalkan" hanya muncul pada hari entri dibuat, untuk salah input.
            </p>
        @endunless
    </section>

    @if ($riwayat->isNotEmpty())
        <section aria-labelledby="judul-riwayat" class="mb-6">
            <h2 id="judul-riwayat" class="text-base font-semibold text-ink">Riwayat anggota</h2>
            <p class="mb-3 mt-1 text-xs text-ink-soft">Siswa yang sudah keluar dari kelas ini. Tetap tersimpan agar
                rekap kelas pada periode lalu tetap benar.</p>

            <x-data-table caption="Riwayat anggota kelas">
                <x-slot name="head">
                    <x-th>NIS / NIM</x-th>
                    <x-th>Nama</x-th>
                    <x-th>Mulai</x-th>
                    <x-th>Hari terakhir</x-th>
                </x-slot>

                @foreach ($riwayat as $s)
                    <tr>
                        <x-td class="font-mono">{{ $s->nis_nim }}</x-td>
                        <x-td>{{ $s->nama_lengkap }}</x-td>
                        <x-td class="whitespace-nowrap">{{ $tgl($s->pivot->tanggal_mulai) }}</x-td>
                        <x-td class="whitespace-nowrap">{{ $tgl($s->pivot->tanggal_berakhir) }}</x-td>
                    </tr>
                @endforeach
            </x-data-table>
        </section>
    @endif

    @unless ($readOnly)
        <section aria-labelledby="judul-tambah">
            <h2 id="judul-tambah" class="text-base font-semibold text-ink">Tambah anggota</h2>
            <p class="mb-3 mt-1 text-xs text-ink-soft">Hanya siswa aktif yang belum menjadi anggota kelas mana pun di tahun
                ajaran {{ $ta->nama }}.</p>

            @if (!$kelas->is_active)
                <x-alert>Kelas ini nonaktif dan tidak bisa menerima anggota baru.</x-alert>
            @elseif ($kandidat->isEmpty())
                <x-alert variant="info">
                    Tidak ada siswa yang tersedia. Tambahkan siswa baru di menu
                    <a href="{{ route('siswa.create') }}" class="font-semibold underline">Siswa</a>,
                    atau keluarkan siswa dari kelas lain terlebih dahulu.
                </x-alert>
            @else
                <form method="POST" action="{{ route('kelas.anggota.store', $kelas) }}" x-data="{ q: '', cocok(t) { return this.q === '' || t.includes(this.q.toLowerCase()); } }">
                    @csrf

                    <x-card>
                        <x-field name="tanggal_mulai" label="Tanggal mulai"
                            hint="Hari pertama siswa tercatat di kelas ini. Harus di dalam rentang tahun ajaran.">
                            <x-input name="tanggal_mulai" type="date" :value="$defaultMulai" required
                                min="{{ $ta->tanggal_mulai->toDateString() }}"
                                max="{{ $ta->tanggal_selesai->toDateString() }}" class="sm:w-56" />
                        </x-field>

                        <div class="mb-3 mt-5 flex flex-wrap items-center gap-2">
                            <div class="w-full sm:w-72">
                                <label for="cari-siswa" class="sr-only">Cari siswa</label>
                                <input id="cari-siswa" type="search" x-model="q" placeholder="Cari nama atau NIS/NIM"
                                    class="block w-full rounded-xl border-primary-500 bg-white px-3.5 py-2.5 text-sm text-ink placeholder:text-ink-muted focus:border-primary-700 focus:ring-1 focus:ring-primary-700">
                            </div>
                            <x-btn type="button" variant="secondary"
                                @click="$root.querySelectorAll('[data-row]').forEach(r => { if (r.style.display !== 'none') r.querySelector('input[type=checkbox]').checked = true })">
                                Pilih semua yang tampil
                            </x-btn>
                            <x-btn type="button" variant="ghost"
                                @click="$root.querySelectorAll('input[type=checkbox]').forEach(c => c.checked = false)">
                                Kosongkan pilihan
                            </x-btn>
                        </div>

                        <fieldset>
                            <legend class="sr-only">Pilih siswa yang akan ditambahkan</legend>
                            <div class="max-h-96 divide-y divide-line overflow-y-auto rounded-xl border border-line">
                                @foreach ($kandidat as $s)
                                    <label data-row
                                        data-teks="{{ \Illuminate\Support\Str::lower($s->nama_lengkap . ' ' . $s->nis_nim) }}"
                                        x-show="cocok($el.dataset.teks)"
                                        class="flex min-h-[44px] cursor-pointer items-center gap-3 px-4 py-2 text-sm hover:bg-primary-50">
                                        <input type="checkbox" name="siswa_id[]" value="{{ $s->id }}"
                                            class="h-4 w-4 rounded border-primary-500 text-primary-800 focus:ring-primary-700">
                                        <span class="font-medium text-ink">{{ $s->nama_lengkap }}</span>
                                        <span class="font-mono text-xs text-ink-soft">{{ $s->nis_nim }}</span>
                                        <span class="ml-auto text-xs text-ink-soft">{{ $s->jenis_kelamin }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>

                        <x-btn type="submit" class="mt-4">Tambahkan yang dipilih</x-btn>
                    </x-card>
                </form>
            @endif
        </section>
    @endunless
</x-app-layout>
