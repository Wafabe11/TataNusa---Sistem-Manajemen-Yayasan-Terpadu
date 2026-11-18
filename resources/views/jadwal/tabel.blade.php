@php
    $readOnly = auth()->user()->isUnitReadOnly();
    $px = $grid['px'];
    $kosong = $grid['jumlah'] === 0;
    $hariIni = \Carbon\Carbon::today()->toDateString();
    $tambahOk = $mode === 'kelas' && $kelas && $dipilih?->is_active && !$readOnly;
    $sabtu = $senin->copy()->addDays(5);
    $periodeTampil = collect($periode ?? [])
        ->filter(
            fn($pr) => $mode === 'guru'
                ? true
                : $kelas &&
                    (int) $pr->unit_id === (int) $unitId &&
                    ($pr->seluruh_unit || in_array((int) $kelas->id, $pr->kelas_ids, true)),
        )
        ->values();
    $mingguIni = \Carbon\Carbon::today()->startOfWeek(\Carbon\Carbon::MONDAY);

    $tanggalHari = [];
    foreach ($hariList as $i => $h) {
        $tanggalHari[$h->value] = $senin->copy()->addDays($i);
    }

    $urlMinggu = fn($tgl) => route(
        'jadwal.tabel',
        array_filter([
            'mode' => $mode,
            'ta' => $dipilih?->id,
            'kelas' => $mode === 'kelas' ? $kelas?->id : null,
            'guru' => $mode === 'guru' ? $guru?->id : null,
            'minggu' => $tgl->toDateString(),
        ]),
    );

    $fmt = fn(int $m) => sprintf('%02d:%02d', intdiv($m, 60), $m % 60);
    $durasi = function (int $menit) {
        $j = intdiv($menit, 60);
        $m = $menit % 60;

        return trim(($j ? "{$j} jam" : '') . ' ' . ($m ? "{$m} menit" : '')) ?: '0 menit';
    };
@endphp

<x-app-layout>
    <x-slot name="header">Jadwal</x-slot>

    <x-slot name="actions">
        @if ($tambahOk)
            <x-btn :href="route('jadwal-khusus.create', ['kelas' => $kelas->id])" variant="secondary">
                <x-heroicon-o-plus class="h-4 w-4" /> Jadwal khusus
            </x-btn>
            <x-btn :href="route('jadwal.create', ['kelas' => $kelas->id])">
                <x-heroicon-o-plus class="h-4 w-4" /> Jadwal kelas ini
            </x-btn>
        @endif
    </x-slot>

    @include('jadwal._tab', ['aktif' => 'tabel'])

    <x-flash />

    @if ($mode === 'kelas' && $tahunAjarans->isEmpty())
        <x-alert>
            Belum ada tahun ajaran di unit ini. Buat dulu di menu
            <a href="{{ route('tahun-ajaran.index') }}" class="font-semibold underline">Tahun Ajaran</a>.
        </x-alert>
    @else
        <div class="mb-4 flex flex-wrap items-center gap-3">
            <nav aria-label="Mode tabel" class="inline-flex rounded-xl border border-line bg-white p-1 text-sm">
                <a href="{{ route('jadwal.tabel', array_filter(['mode' => 'kelas', 'ta' => $dipilih?->id, 'minggu' => $senin->toDateString()])) }}"
                    @if ($mode === 'kelas') aria-current="page" @endif
                    class="inline-flex min-h-[40px] items-center rounded-lg px-4 font-medium transition-colors {{ $mode === 'kelas' ? 'bg-primary-100 text-primary-800' : 'text-ink-soft hover:bg-primary-50 hover:text-ink' }}">Per
                    kelas</a>
                <a href="{{ route('jadwal.tabel', array_filter(['mode' => 'guru', 'ta' => $dipilih?->id, 'minggu' => $senin->toDateString()])) }}"
                    @if ($mode === 'guru') aria-current="page" @endif
                    class="inline-flex min-h-[40px] items-center rounded-lg px-4 font-medium transition-colors {{ $mode === 'guru' ? 'bg-primary-100 text-primary-800' : 'text-ink-soft hover:bg-primary-50 hover:text-ink' }}">Per
                    guru</a>
            </nav>

            <form method="GET" action="{{ route('jadwal.tabel') }}" class="flex flex-wrap items-center gap-2">
                <input type="hidden" name="mode" value="{{ $mode }}">
                <input type="hidden" name="minggu" value="{{ $senin->toDateString() }}">
                @if ($dipilih && $mode === 'guru')
                    <input type="hidden" name="ta" value="{{ $dipilih->id }}">
                @endif

                @if ($mode === 'kelas')
                    <div class="w-full sm:w-60">
                        <label for="ta" class="sr-only">Tahun ajaran</label>
                        <x-select name="ta" onchange="this.form.kelas.value=''">
                            @foreach ($tahunAjarans as $t)
                                <option value="{{ $t->id }}" @selected($dipilih?->id === $t->id)>
                                    {{ $t->nama }}{{ $t->is_active ? ' (aktif)' : ' (arsip)' }}</option>
                            @endforeach
                        </x-select>
                    </div>
                    <div class="w-full sm:w-56">
                        <label for="kelas" class="sr-only">Kelas</label>
                        <x-select name="kelas">
                            @foreach ($kelasList as $k)
                                <option value="{{ $k->id }}" @selected($kelas?->id === $k->id)>Kelas
                                    {{ $k->nama }}{{ $k->is_active ? '' : ' (nonaktif)' }}</option>
                            @endforeach
                        </x-select>
                    </div>
                @else
                    <div class="w-full sm:w-72">
                        <label for="guru" class="sr-only">Guru</label>
                        <x-select name="guru">
                            @foreach ($guruList as $g)
                                <option value="{{ $g->id }}" @selected($guru?->id === $g->id)>
                                    {{ $g->nama_lengkap }}{{ $g->is_active ? '' : ' (nonaktif)' }}</option>
                            @endforeach
                        </x-select>
                    </div>
                @endif

                <x-btn type="submit" variant="secondary">Terapkan</x-btn>
            </form>
        </div>

        @if ($mode === 'kelas' && !$kelas)
            <x-alert variant="info">
                Belum ada kelas di tahun ajaran ini.
                <a href="{{ route('kelas.index', ['ta' => $dipilih?->id]) }}" class="font-semibold underline">Buat
                    kelas</a>.
            </x-alert>
        @elseif ($mode === 'guru' && !$guru)
            <x-alert variant="info">
                Belum ada guru di unit ini.
                <a href="{{ route('guru.index') }}" class="font-semibold underline">Tambah guru</a>.
            </x-alert>
        @else
            <nav aria-label="Navigasi minggu" class="mb-3 flex flex-wrap items-center gap-2">
                <x-btn :href="$urlMinggu($senin->copy()->subWeek())" variant="secondary" size="sm">
                    <x-heroicon-o-chevron-left class="h-4 w-4" /> Sebelumnya
                </x-btn>
                <x-btn :href="$urlMinggu($mingguIni)" variant="secondary" size="sm">Minggu ini</x-btn>
                <x-btn :href="$urlMinggu($senin->copy()->addWeek())" variant="secondary" size="sm">
                    Berikutnya <x-heroicon-o-chevron-right class="h-4 w-4" />
                </x-btn>

                <form method="GET" action="{{ route('jadwal.tabel') }}" class="flex items-center gap-2">
                    <input type="hidden" name="mode" value="{{ $mode }}">
                    @if ($dipilih)
                        <input type="hidden" name="ta" value="{{ $dipilih->id }}">
                    @endif
                    @if ($mode === 'kelas' && $kelas)
                        <input type="hidden" name="kelas" value="{{ $kelas->id }}">
                    @elseif ($mode === 'guru' && $guru)
                        <input type="hidden" name="guru" value="{{ $guru->id }}">
                    @endif
                    <label for="minggu" class="sr-only">Ke minggu yang memuat tanggal</label>
                    <x-input name="minggu" type="date" :value="$senin->toDateString()" class="!w-44" />
                    <x-btn type="submit" variant="ghost" size="sm">Lihat</x-btn>
                </form>

                <p class="ml-auto text-sm font-medium text-ink">
                    {{ $senin->translatedFormat('d M') }} - {{ $sabtu->translatedFormat('d M Y') }}
                </p>
            </nav>

            <div class="mb-3 flex flex-wrap items-center justify-between gap-2 text-sm text-ink-soft">
                <p>
                    @if ($mode === 'kelas')
                        <span class="font-semibold text-ink">Kelas {{ $kelas->nama }}</span> &middot;
                        {{ $dipilih->nama }}
                    @else
                        <span class="font-semibold text-ink">{{ $guru->nama_lengkap }}</span> &middot; tahun ajaran
                        aktif di semua unit
                    @endif
                    &middot; {{ $grid['jumlah'] }} sesi minggu ini, total {{ $durasi($grid['total_menit']) }}
                </p>

                <p class="flex flex-wrap items-center gap-3 text-xs">
                    @if ($mode === 'guru')
                        <span class="inline-flex items-center gap-1.5"><span aria-hidden="true"
                                class="h-3 w-3 rounded border border-primary-500 bg-primary-100"></span> Unit ini</span>
                        <span class="inline-flex items-center gap-1.5"><span aria-hidden="true"
                                class="h-3 w-3 rounded border border-amber-300 bg-amber-100"></span> Unit lain (hanya
                            lihat)</span>
                    @endif
                    <span class="inline-flex items-center gap-1.5"><span aria-hidden="true"
                            class="h-3 w-3 rounded border-2 border-dashed border-primary-800 bg-white"></span> Jadwal
                        khusus</span>
                </p>
            </div>

            @if ($mode === 'kelas' && !$dipilih->is_active)
                @foreach ($periodeTampil as $pr)
                    <x-alert variant="info" class="mb-3">
                        <strong>{{ $pr->nama }}</strong>
                        ({{ $pr->unit }},
                        {{ \Carbon\Carbon::parse($pr->tanggal_mulai)->translatedFormat('d M Y') }}
                        sampai {{ \Carbon\Carbon::parse($pr->tanggal_selesai)->translatedFormat('d M Y') }})
                        :
                        jadwal reguler dihentikan{{ $pr->seluruh_unit ? '' : ' untuk kelas tertentu' }}.
                        Pada tanggal itu hanya jadwal khusus yang berlaku.
                    </x-alert>
                @endforeach
                <x-alert class="mb-3">Tahun ajaran ini berstatus arsip, jadi jadwalnya hanya bisa dilihat.</x-alert>
            @endif

            <p class="sr-only">
                Tampilan ini berupa tabel visual per hari. Daftar lengkap yang mudah dibaca pembaca layar tersedia di
                tab Daftar dan tab Jadwal khusus.
            </p>

            <x-card flush class="overflow-hidden">
                <div class="overflow-x-auto">
                    <div style="min-width: 760px;">
                        <div class="grid border-b border-line bg-primary-50 text-sm font-semibold text-ink-soft"
                            style="grid-template-columns: 56px repeat(6, minmax(0, 1fr));">
                            <div class="sticky left-0 z-10 bg-primary-50 px-2 py-3"></div>
                            @foreach ($hariList as $h)
                                @php
                                    $tgl = $tanggalHari[$h->value];
                                    $kolomHariIni = $tgl->toDateString() === $hariIni;
                                @endphp
                                <div @if ($kolomHariIni) aria-current="date" @endif
                                    class="border-l border-line px-2 py-2 text-center {{ $kolomHariIni ? 'bg-primary-100 text-primary-900' : '' }}">
                                    <p>{{ $h->label() }}</p>
                                    <p class="text-xs font-normal">
                                        {{ $tgl->translatedFormat('d M') }}{{ $kolomHariIni ? ' (hari ini)' : '' }}
                                    </p>
                                    @php
                                        $prHari =
                                            $mode === 'kelas'
                                                ? $periodeTampil->first(
                                                    fn($x) => $tgl->toDateString() >= $x->tanggal_mulai &&
                                                        $tgl->toDateString() <= $x->tanggal_selesai,
                                                )
                                                : null;
                                    @endphp
                                    @if ($prHari)
                                        <p class="truncate text-xs font-normal" title="{{ $prHari->nama }}">
                                            {{ $prHari->nama }}</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>

                        <div class="grid" style="grid-template-columns: 56px repeat(6, minmax(0, 1fr));">
                            <div class="sticky left-0 z-10 bg-white" style="height: {{ $grid['tinggi'] }}px;"
                                aria-hidden="true">
                                <div class="relative h-full">
                                    @foreach ($grid['jam'] as $j)
                                        <span
                                            class="absolute right-2 text-xs text-ink-muted {{ $loop->first ? '' : '-translate-y-1/2' }}"
                                            style="top: {{ $j['y'] }}px;">{{ $j['label'] }}</span>
                                    @endforeach
                                </div>
                            </div>

                            @foreach ($hariList as $h)
                                @php $tgl = $tanggalHari[$h->value]; @endphp
                                <div role="list"
                                    aria-label="Jadwal hari {{ $h->label() }}, {{ $tgl->translatedFormat('d M Y') }}"
                                    class="relative border-l border-line" style="height: {{ $grid['tinggi'] }}px;">
                                    @foreach ($grid['jam'] as $j)
                                        <div aria-hidden="true" class="absolute inset-x-0 border-t border-line"
                                            style="top: {{ $j['y'] }}px;"></div>
                                    @endforeach

                                    @foreach ($grid['hari'][$h->value] as $e)
                                        @php
                                            $khusus = $e->tipe === 'khusus';
                                            $top = ($e->mulai - $grid['awal']) * $px;
                                            $tinggi = max(($e->selesai - $e->mulai) * $px, 34);
                                            $kiri = ($e->lajur / $e->jumlah_lajur) * 100;
                                            $lebar = 100 / $e->jumlah_lajur;
                                            $sendiri = (int) $e->unit_id === $unitId;
                                            $warna = $sendiri
                                                ? 'border-primary-500 bg-primary-100 text-primary-900'
                                                : 'border-amber-300 bg-amber-100 text-amber-900';
                                            $warna2 = $sendiri ? 'text-primary-800' : 'text-amber-800';
                                            $bolehKlik =
                                                !$readOnly &&
                                                $e->ta_aktif &&
                                                $sendiri &&
                                                (!$khusus || $e->tanggal >= $hariIni);
                                            $link = $bolehKlik
                                                ? ($khusus
                                                    ? route('jadwal-khusus.edit', $e->id)
                                                    : route('jadwal.edit', $e->id))
                                                : null;
                                            $tag = $link ? 'a' : 'div';
                                            $judul =
                                                $fmt($e->mulai) .
                                                '-' .
                                                $fmt($e->selesai) .
                                                ' | ' .
                                                $e->mapel .
                                                ' | kelas ' .
                                                $e->kelas .
                                                ' | ' .
                                                $e->guru .
                                                ' | ruang ' .
                                                $e->ruang .
                                                ' | ' .
                                                $e->unit .
                                                ($khusus
                                                    ? ' | Jadwal khusus' .
                                                        ($e->pengganti ? ' (pengganti)' : ' (tambahan)') .
                                                        ': ' .
                                                        $e->keterangan
                                                    : '');
                                        @endphp
                                        <div role="listitem" title="{{ $judul }}" class="absolute"
                                            style="top: {{ $top }}px; height: {{ $tinggi - 2 }}px; left: calc({{ $kiri }}% + 2px); width: calc({{ $lebar }}% - 4px);">
                                            <{{ $tag }}
                                                @if ($link) href="{{ $link }}" @endif
                                                class="block h-full overflow-hidden rounded-lg px-1.5 py-1 text-xs leading-tight {{ $khusus ? 'border-2 border-dashed' : 'border' }} {{ $warna }} {{ $link ? 'transition-colors hover:brightness-95' : '' }}">
                                                <p class="font-semibold">
                                                    {{ $fmt($e->mulai) }}-{{ $fmt($e->selesai) }}@if ($khusus)
                                                        &middot; Khusus
                                                    @endif
                                                </p>
                                                <p class="truncate font-medium">{{ $e->mapel }}</p>
                                                @if ($khusus)
                                                    <p class="truncate {{ $warna2 }}">{{ $e->keterangan }}</p>
                                                @endif
                                                @if ($mode === 'kelas')
                                                    <p class="truncate {{ $warna2 }}">{{ $e->guru }}</p>
                                                    <p class="truncate {{ $warna2 }}">{{ $e->ruang }}</p>
                                                @else
                                                    <p class="truncate">Kelas {{ $e->kelas }}</p>
                                                    <p class="truncate {{ $warna2 }}">
                                                        {{ $e->ruang }}{{ $sendiri ? '' : ' - ' . $e->unit }}</p>
                                                @endif
                                                </{{ $tag }}>
                                        </div>
                                    @endforeach
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </x-card>

            @if ($kosong)
                <p class="mt-3 text-sm text-ink-soft">
                    @if ($mode === 'kelas')
                        Belum ada sesi untuk kelas ini pada minggu ini.
                    @else
                        Belum ada sesi untuk guru ini pada minggu ini.
                    @endif
                </p>
            @endif

            <p class="mt-3 text-xs text-ink-soft">
                Sesi yang digantikan jadwal khusus tidak ditampilkan pada tanggalnya. Jadwal khusus yang tanggalnya
                sudah lewat hanya bisa dilihat.
                @if ($mode === 'guru')
                    Slot unit lain hanya bisa dilihat dan diubah oleh Admin Unit yang bersangkutan.
                @endif
            </p>
        @endif
    @endif
</x-app-layout>
