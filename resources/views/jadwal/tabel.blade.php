@php
    $readOnly = auth()->user()->isUnitReadOnly();
    $px = $grid['px'];
    $kosong = $grid['jumlah'] === 0;
    $tambahOk = $mode === 'kelas' && $kelas && $dipilih?->is_active && !$readOnly;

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
            <x-btn :href="route('jadwal.create', ['kelas' => $kelas->id])">
                <x-heroicon-o-plus class="h-4 w-4" /> Tambah jadwal kelas ini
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
                <a href="{{ route('jadwal.tabel', array_filter(['mode' => 'kelas', 'ta' => $dipilih?->id])) }}"
                    @if ($mode === 'kelas') aria-current="page" @endif
                    class="inline-flex min-h-[40px] items-center rounded-lg px-4 font-medium transition-colors {{ $mode === 'kelas' ? 'bg-primary-100 text-primary-800' : 'text-ink-soft hover:bg-primary-50 hover:text-ink' }}">Per
                    kelas</a>
                <a href="{{ route('jadwal.tabel', array_filter(['mode' => 'guru', 'ta' => $dipilih?->id])) }}"
                    @if ($mode === 'guru') aria-current="page" @endif
                    class="inline-flex min-h-[40px] items-center rounded-lg px-4 font-medium transition-colors {{ $mode === 'guru' ? 'bg-primary-100 text-primary-800' : 'text-ink-soft hover:bg-primary-50 hover:text-ink' }}">Per
                    guru</a>
            </nav>

            <form method="GET" action="{{ route('jadwal.tabel') }}" class="flex flex-wrap items-center gap-2">
                <input type="hidden" name="mode" value="{{ $mode }}">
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
            <div class="mb-3 flex flex-wrap items-center justify-between gap-2 text-sm text-ink-soft">
                <p>
                    @if ($mode === 'kelas')
                        <span class="font-semibold text-ink">Kelas {{ $kelas->nama }}</span> &middot;
                        {{ $dipilih->nama }}
                    @else
                        <span class="font-semibold text-ink">{{ $guru->nama_lengkap }}</span> &middot; jadwal tahun
                        ajaran aktif di semua unit
                    @endif
                    &middot; {{ $grid['jumlah'] }} sesi, total {{ $durasi($grid['total_menit']) }} per minggu
                </p>

                @if ($mode === 'guru')
                    <p class="flex flex-wrap items-center gap-3 text-xs">
                        <span class="inline-flex items-center gap-1.5"><span aria-hidden="true"
                                class="h-3 w-3 rounded border border-primary-500 bg-primary-100"></span> Unit ini</span>
                        <span class="inline-flex items-center gap-1.5"><span aria-hidden="true"
                                class="h-3 w-3 rounded border border-amber-300 bg-amber-100"></span> Unit lain (hanya
                            lihat)</span>
                    </p>
                @endif
            </div>

            @if ($mode === 'kelas' && !$dipilih->is_active)
                <x-alert class="mb-3">Tahun ajaran ini berstatus arsip, jadi jadwalnya hanya bisa dilihat.</x-alert>
            @endif

            <p class="sr-only">
                Tampilan ini berupa tabel visual per hari. Daftar lengkap yang mudah dibaca pembaca layar tersedia di
                tab Daftar.
            </p>

            <x-card flush class="overflow-hidden">
                <div class="overflow-x-auto">
                    <div style="min-width: 760px;">
                        <div class="grid border-b border-line bg-primary-50 text-sm font-semibold text-ink-soft"
                            style="grid-template-columns: 56px repeat(6, minmax(0, 1fr));">
                            <div class="sticky left-0 z-10 bg-primary-50 px-2 py-3"></div>
                            @foreach ($hariList as $h)
                                <div class="border-l border-line px-2 py-3 text-center">{{ $h->label() }}</div>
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
                                <div role="list" aria-label="Jadwal hari {{ $h->label() }}"
                                    class="relative border-l border-line" style="height: {{ $grid['tinggi'] }}px;">
                                    @foreach ($grid['jam'] as $j)
                                        <div aria-hidden="true" class="absolute inset-x-0 border-t border-line"
                                            style="top: {{ $j['y'] }}px;"></div>
                                    @endforeach

                                    @foreach ($grid['hari'][$h->value] as $e)
                                        @php
                                            $top = ($e->mulai - $grid['awal']) * $px;
                                            $tinggi = max(($e->selesai - $e->mulai) * $px, 34);
                                            $kiri = ($e->lajur / $e->jumlah_lajur) * 100;
                                            $lebar = 100 / $e->jumlah_lajur;
                                            $sendiri = (int) $e->unit_id === $unitId;
                                            $warna = $sendiri
                                                ? 'border-primary-500 bg-primary-100 text-primary-900'
                                                : 'border-amber-300 bg-amber-100 text-amber-900';
                                            $warna2 = $sendiri ? 'text-primary-800' : 'text-amber-800';
                                            $link =
                                                !$readOnly && $e->ta_aktif && $sendiri
                                                    ? route('jadwal.edit', $e->id)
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
                                                $e->unit;
                                        @endphp
                                        <div role="listitem" title="{{ $judul }}" class="absolute"
                                            style="top: {{ $top }}px; height: {{ $tinggi - 2 }}px; left: calc({{ $kiri }}% + 2px); width: calc({{ $lebar }}% - 4px);">
                                            <{{ $tag }}
                                                @if ($link) href="{{ $link }}" @endif
                                                class="block h-full overflow-hidden rounded-lg border px-1.5 py-1 text-xs leading-tight {{ $warna }} {{ $link ? 'transition-colors hover:brightness-95' : '' }}">
                                                <p class="font-semibold">{{ $fmt($e->mulai) }}-{{ $fmt($e->selesai) }}
                                                </p>
                                                <p class="truncate font-medium">{{ $e->mapel }}</p>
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
                        Belum ada jadwal untuk kelas ini.
                    @else
                        Belum ada jadwal untuk guru ini di tahun ajaran aktif.
                    @endif
                </p>
            @endif

            @if ($mode === 'guru')
                <p class="mt-3 text-xs text-ink-soft">
                    Menampilkan seluruh sesi guru di tahun ajaran aktif tiap unit, termasuk unit lain. Slot unit lain
                    hanya bisa dilihat dan diubah oleh Admin Unit yang bersangkutan.
                </p>
            @endif
        @endif
    @endif
</x-app-layout>
