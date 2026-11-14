@php
    $khusus = $khusus ?? null;
    $edit = $khusus !== null;
    $penugasan = $penugasan ?? collect();
    $kelasList = $kelasList ?? collect();
    $reguler = $reguler ?? collect();
    $kelasDipilih = $kelasDipilih ?? null;
    $p = $edit ? $khusus->penugasan : null;
    $minTanggal = $edit || !$ta ? '' : max(\Carbon\Carbon::today()->toDateString(), $ta->tanggal_mulai->toDateString());
    $maksTanggal = $edit || !$ta ? '' : $ta->tanggal_selesai->toDateString();
@endphp

<x-app-layout>
    <x-slot name="header">{{ $edit ? 'Ubah Jadwal Khusus' : 'Tambah Jadwal Khusus' }}</x-slot>

    <x-flash />

    @if (!$edit && !$ta)
        <x-alert class="max-w-3xl">
            Unit ini belum memiliki tahun ajaran aktif. Jadwal khusus hanya bisa dibuat untuk tahun ajaran yang sedang
            aktif.
            Aktifkan di menu <a href="{{ route('tahun-ajaran.index') }}" class="font-semibold underline">Tahun Ajaran</a>.
        </x-alert>
    @elseif (!$edit && $penugasan->isEmpty())
        <x-alert class="max-w-3xl">
            Belum ada penugasan mengajar yang aktif di tahun ajaran {{ $ta->nama }}. Jadwal khusus dibuat dari
            penugasan, jadi buat dulu di menu
            <a href="{{ route('penugasan-mengajar.create', ['ta' => $ta->id]) }}"
                class="font-semibold underline">Penugasan Mengajar</a>.
        </x-alert>
    @elseif ($ruangList->isEmpty())
        <x-alert class="max-w-3xl">
            Belum ada ruang aktif. Buat dulu di menu <a href="{{ route('ruang.create') }}"
                class="font-semibold underline">Ruang</a>.
        </x-alert>
    @else
        <form method="POST"
            action="{{ $edit ? route('jadwal-khusus.update', $khusus) : route('jadwal-khusus.store') }}"
            class="max-w-3xl" x-data="{
                kelas: @js((string) old('kelas_filter', $kelasDipilih)),
                pens: @js($penugasan),
                oldPen: @js((string) old('penugasan_id', '')),
                reguler: @js($reguler),
                tanggal: @js((string) old('tanggal', '')),
                target: @js((string) old('jadwal_reguler_id', '')),
                mulai: @js((string) old('jam_mulai', $edit ? substr($khusus->jam_mulai, 0, 5) : '')),
                selesai: @js((string) old('jam_selesai', $edit ? substr($khusus->jam_selesai, 0, 5) : '')),
                ruang: @js((string) old('ruang_id', $edit ? $khusus->ruang_id : '')),
                get hari() {
                    if (!this.tanggal) { return ''; }
                    const d = new Date(this.tanggal + 'T00:00:00');
                    return ['', 'SENIN', 'SELASA', 'RABU', 'KAMIS', 'JUMAT', 'SABTU'][d.getDay()] || '';
                },
                get tampilPens() { return this.pens.filter(p => String(p.kelas_id) === this.kelas); },
                get tampilTarget() { return this.reguler.filter(r => String(r.kelas_id) === this.kelas && r.hari === this.hari); },
                pilihTarget() {
                    const r = this.reguler.find(x => String(x.id) === this.target);
                    if (r && !this.mulai && !this.selesai && !this.ruang) {
                        this.mulai = r.mulai;
                        this.selesai = r.selesai;
                        this.ruang = String(r.ruang_id);
                    }
                }
            }">
            @csrf
            @if ($edit)
                @method('PUT')
            @endif

            <x-card>
                <div class="space-y-5">
                    @if ($edit)
                        <div class="rounded-xl bg-canvas px-4 py-3 text-sm">
                            <p class="font-medium text-ink">{{ $p->mataPelajaran->nama }} &middot; kelas
                                {{ $p->kelas->nama }}</p>
                            <p class="text-ink-soft">{{ $p->guru->nama_lengkap }} &middot;
                                {{ $khusus->tanggal->translatedFormat('l, d M Y') }}</p>
                            <p class="mt-1 text-xs text-ink-soft">
                                {{ $khusus->jadwal_reguler_id ? 'Menggantikan satu sesi reguler.' : 'Sesi tambahan.' }}
                                Tanggal, guru, mata pelajaran, dan kelas tidak bisa diganti. Untuk menggantinya, hapus
                                jadwal khusus ini lalu buat yang baru.
                            </p>
                        </div>
                    @else
                        <x-field name="kelas_filter" label="Kelas"
                            hint="Hanya kelas yang sudah punya penugasan mengajar di tahun ajaran {{ $ta->nama }}.">
                            <x-select name="kelas_filter" x-model="kelas">
                                <option value="">Pilih kelas</option>
                                @foreach ($kelasList as $k)
                                    <option value="{{ $k->id }}">{{ $k->nama }} (tingkat
                                        {{ $k->tingkat }})</option>
                                @endforeach
                            </x-select>
                        </x-field>

                        <x-field name="penugasan_id" label="Mata pelajaran dan guru">
                            <x-select name="penugasan_id" required>
                                <option value="">Pilih mata pelajaran dan guru</option>
                                <template x-for="p in tampilPens" :key="p.id">
                                    <option :value="p.id" x-text="p.label" :selected="String(p.id) === oldPen">
                                    </option>
                                </template>
                            </x-select>
                        </x-field>

                        <div>
                            <x-field name="tanggal" label="Tanggal"
                                hint="Hari ini atau mendatang, Senin sampai Sabtu, di dalam tahun ajaran {{ $ta->nama }}.">
                                <x-input name="tanggal" type="date" required x-model="tanggal"
                                    min="{{ $minTanggal }}" max="{{ $maksTanggal }}" class="sm:w-60" />
                            </x-field>
                            <p x-show="tanggal && hari === ''" x-cloak class="mt-1.5 text-sm text-red-700">Jadwal hanya
                                untuk hari Senin sampai Sabtu.</p>
                        </div>

                        <div>
                            <x-field name="jadwal_reguler_id" label="Menggantikan sesi reguler" optional
                                hint="Pilih kalau sesi ini menggantikan satu sesi reguler kelas itu pada tanggal tersebut. Kosongkan untuk sesi tambahan.">
                                <x-select name="jadwal_reguler_id" x-model="target" @change="pilihTarget()">
                                    <option value="">Tidak menggantikan (sesi tambahan)</option>
                                    <template x-for="r in tampilTarget" :key="r.id">
                                        <option :value="r.id" x-text="r.label"
                                            :selected="String(r.id) === target"></option>
                                    </template>
                                </x-select>
                            </x-field>
                            <p x-show="kelas && tanggal && hari !== '' && tampilTarget.length === 0" x-cloak
                                class="mt-1.5 text-xs text-ink-soft">
                                Tidak ada sesi reguler kelas ini pada hari itu, jadi sesi ini akan menjadi sesi
                                tambahan.
                            </p>
                        </div>
                    @endif

                    <div class="grid gap-5 sm:grid-cols-2">
                        <x-field name="jam_mulai" label="Jam mulai">
                            <x-input name="jam_mulai" type="time" required x-model="mulai" />
                        </x-field>

                        <x-field name="jam_selesai" label="Jam selesai">
                            <x-input name="jam_selesai" type="time" required x-model="selesai" />
                        </x-field>
                    </div>

                    <x-field name="ruang_id" label="Ruang">
                        <x-select name="ruang_id" required x-model="ruang">
                            <option value="">Pilih ruang</option>
                            @foreach ($ruangList as $r)
                                <option value="{{ $r->id }}">
                                    {{ $r->nama_kode }}{{ $r->gedung ? ' (' . $r->gedung . ')' : '' }}{{ $r->is_active ? '' : ' - nonaktif' }}
                                </option>
                            @endforeach
                        </x-select>
                    </x-field>

                    <x-field name="keterangan" label="Keterangan"
                        hint="Alasan atau nama kegiatan, contoh: UTS Matematika, atau Guru berhalangan.">
                        <x-input name="keterangan" :value="$khusus?->keterangan" required maxlength="255" />
                    </x-field>
                </div>

                <x-alert variant="info" class="mt-5">
                    <ul class="list-inside list-disc space-y-1">
                        <li>Sistem memeriksa bentrokan guru (termasuk di unit lain), ruang, dan kelas pada tanggal itu.
                            Sesi yang bentrok tidak bisa disimpan.</li>
                        <li>Sesi reguler yang digantikan tidak ditampilkan dan tidak dihitung bentrok pada tanggal itu.
                            Jadwal reguler sendiri tidak berubah.</li>
                        <li>Jadwal khusus yang sudah dibuat hanya bisa diubah jam, ruang, dan keterangannya.</li>
                    </ul>
                </x-alert>

                <div class="mt-6 flex flex-wrap items-center gap-3">
                    <x-btn type="submit">{{ $edit ? 'Simpan perubahan' : 'Simpan' }}</x-btn>
                    @unless ($edit)
                        <x-btn type="submit" name="lagi" value="1" variant="secondary">Simpan dan tambah
                            lagi</x-btn>
                    @endunless
                    <x-btn :href="route('jadwal-khusus.index')" variant="ghost">Batal</x-btn>
                </div>
            </x-card>
        </form>
    @endif

    @include('jadwal._konflik')
</x-app-layout>
