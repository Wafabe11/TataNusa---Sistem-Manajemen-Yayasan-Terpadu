@php
    $readOnly = auth()->user()->isUnitReadOnly();
    $px = $grid['px'];

    $palet = [
        'border-indigo-300 bg-indigo-100 text-indigo-900',
        'border-emerald-300 bg-emerald-100 text-emerald-900',
        'border-amber-300 bg-amber-100 text-amber-900',
        'border-rose-300 bg-rose-100 text-rose-900',
        'border-sky-300 bg-sky-100 text-sky-900',
        'border-violet-300 bg-violet-100 text-violet-900',
        'border-teal-300 bg-teal-100 text-teal-900',
        'border-orange-300 bg-orange-100 text-orange-900',
    ];

    $fmt = fn(int $m) => sprintf('%02d:%02d', intdiv($m, 60), $m % 60);
    $durasi = function (int $menit) {
        $j = intdiv($menit, 60);
        $m = $menit % 60;

        return trim(($j ? "{$j} jam" : '') . ' ' . ($m ? "{$m} menit" : '')) ?: '0 menit';
    };

    $kosong = $grid['jumlah'] === 0;
@endphp

<x-app-layout>
    <x-slot name="header">Jadwal</x-slot>

    @include('jadwal._tab', ['aktif' => 'tabel'])

    @if ($mode === 'kelas' && $tahunAjarans->isEmpty())
        <div class="rounded-xl border border-amber-300 bg-amber-50 p-5 text-sm text-amber-800">
            Belum ada tahun ajaran di unit ini. Buat dulu di menu
            <a href="{{ route('tahun-ajaran.index') }}" class="font-semibold underline">Tahun Ajaran</a>.
        </div>
    @else
        <div class="mb-4 flex flex-wrap items-center gap-3">
            <div class="inline-flex rounded-lg border border-slate-200 bg-white p-1 text-sm">
                <a href="{{ route('jadwal.tabel', array_filter(['mode' => 'kelas', 'ta' => $dipilih?->id])) }}"
                    class="rounded-md px-4 py-1.5 font-medium {{ $mode === 'kelas' ? 'bg-slate-800 text-white' : 'text-slate-600 hover:bg-slate-100' }}">Per
                    kelas</a>
                <a href="{{ route('jadwal.tabel', array_filter(['mode' => 'guru', 'ta' => $dipilih?->id])) }}"
                    class="rounded-md px-4 py-1.5 font-medium {{ $mode === 'guru' ? 'bg-slate-800 text-white' : 'text-slate-600 hover:bg-slate-100' }}">Per
                    guru</a>
            </div>

            <form method="GET" action="{{ route('jadwal.tabel') }}" class="flex flex-wrap items-center gap-2">
                <input type="hidden" name="mode" value="{{ $mode }}">
                @if ($dipilih && $mode === 'guru')
                    <input type="hidden" name="ta" value="{{ $dipilih->id }}">
                @endif

                @if ($mode === 'kelas')
                    <select name="ta" onchange="this.form.kelas.value=''; this.form.submit()"
                        class="rounded-lg border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @foreach ($tahunAjarans as $t)
                            <option value="{{ $t->id }}" @selected($dipilih?->id === $t->id)>
                                {{ $t->nama }}{{ $t->is_active ? ' (aktif)' : ' (arsip)' }}</option>
                        @endforeach
                    </select>

                    <select name="kelas" onchange="this.form.submit()"
                        class="rounded-lg border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @foreach ($kelasList as $k)
                            <option value="{{ $k->id }}" @selected($kelas?->id === $k->id)>Kelas
                                {{ $k->nama }}{{ $k->is_active ? '' : ' (nonaktif)' }}</option>
                        @endforeach
                    </select>
                @else
                    <select name="guru" onchange="this.form.submit()"
                        class="rounded-lg border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @foreach ($guruList as $g)
                            <option value="{{ $g->id }}" @selected($guru?->id === $g->id)>
                                {{ $g->nama_lengkap }}{{ $g->is_active ? '' : ' (nonaktif)' }}</option>
                        @endforeach
                    </select>
                @endif
            </form>

            @if ($mode === 'kelas' && $kelas && $dipilih?->is_active && !$readOnly)
                <a href="{{ route('jadwal.create', ['kelas' => $kelas->id]) }}"
                    class="ml-auto inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                    <x-heroicon-o-plus class="h-4 w-4" /> Tambah jadwal kelas ini
                </a>
            @endif
        </div>

        @if ($mode === 'kelas' && !$kelas)
            <div class="rounded-xl border border-slate-200 bg-white p-8 text-center text-sm text-slate-500">
                Belum ada kelas di tahun ajaran ini.
                <a href="{{ route('kelas.index', ['ta' => $dipilih?->id]) }}"
                    class="font-semibold text-indigo-600 underline">Buat kelas</a>.
            </div>
        @elseif ($mode === 'guru' && !$guru)
            <div class="rounded-xl border border-slate-200 bg-white p-8 text-center text-sm text-slate-500">
                Belum ada guru di unit ini.
                <a href="{{ route('guru.index') }}" class="font-semibold text-indigo-600 underline">Tambah guru</a>.
            </div>
        @else
            <div class="mb-3 flex flex-wrap items-center justify-between gap-2 text-sm text-slate-600">
                <p>
                    @if ($mode === 'kelas')
                        <span class="font-semibold text-slate-900">Kelas {{ $kelas->nama }}</span> &middot;
                        {{ $dipilih->nama }}
                    @else
                        <span class="font-semibold text-slate-900">{{ $guru->nama_lengkap }}</span> &middot; jadwal
                        tahun ajaran aktif di semua unit
                    @endif
                    &middot; {{ $grid['jumlah'] }} sesi, total {{ $durasi($grid['total_menit']) }} per minggu
                </p>

                @if ($mode === 'guru')
                    <p class="flex items-center gap-3 text-xs">
                        <span class="inline-flex items-center gap-1"><span
                                class="h-3 w-3 rounded border border-indigo-300 bg-indigo-100"></span> Unit ini</span>
                        <span class="inline-flex items-center gap-1"><span
                                class="h-3 w-3 rounded border border-amber-300 bg-amber-100"></span> Unit lain (hanya
                            lihat)</span>
                    </p>
                @endif
            </div>

            @if ($mode === 'kelas' && !$dipilih->is_active)
                <p class="mb-3 rounded-lg bg-amber-50 px-3 py-2 text-xs text-amber-800">Tahun ajaran ini berstatus
                    arsip, jadi jadwalnya hanya bisa dilihat.</p>
            @endif

            <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
                <div style="min-width: 760px;">
                    <div class="grid border-b border-slate-200 bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-600"
                        style="grid-template-columns: 56px repeat(6, minmax(0, 1fr));">
                        <div class="px-2 py-3"></div>
                        @foreach ($hariList as $h)
                            <div class="border-l border-slate-200 px-2 py-3 text-center">{{ $h->label() }}</div>
                        @endforeach
                    </div>

                    <div class="grid" style="grid-template-columns: 56px repeat(6, minmax(0, 1fr));">
                        <div class="relative" style="height: {{ $grid['tinggi'] }}px;">
                            @foreach ($grid['jam'] as $j)
                                <span
                                    class="absolute right-2 text-xs text-slate-400 {{ $loop->first ? '' : '-translate-y-1/2' }}"
                                    style="top: {{ $j['y'] }}px;">{{ $j['label'] }}</span>
                            @endforeach
                        </div>

                        @foreach ($hariList as $h)
                            <div class="relative border-l border-slate-200" style="height: {{ $grid['tinggi'] }}px;">
                                @foreach ($grid['jam'] as $j)
                                    <div class="absolute inset-x-0 border-t border-slate-100"
                                        style="top: {{ $j['y'] }}px;"></div>
                                @endforeach

                                @foreach ($grid['hari'][$h->value] as $e)
                                    @php
                                        $top = ($e->mulai - $grid['awal']) * $px;
                                        $tinggi = max(($e->selesai - $e->mulai) * $px, 34);
                                        $kiri = ($e->lajur / $e->jumlah_lajur) * 100;
                                        $lebar = 100 / $e->jumlah_lajur;
                                        $sendiri = (int) $e->unit_id === $unitId;
                                        $warna =
                                            $mode === 'guru'
                                                ? ($sendiri
                                                    ? $palet[0]
                                                    : $palet[2])
                                                : $palet[$e->mapel_id % count($palet)];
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
                                    <{{ $tag }}
                                        @if ($link) href="{{ $link }}" @endif
                                        title="{{ $judul }}"
                                        class="absolute overflow-hidden rounded-md border px-1.5 py-1 text-xs leading-tight shadow-sm {{ $warna }}"
                                        style="top: {{ $top }}px; height: {{ $tinggi - 2 }}px; left: calc({{ $kiri }}% + 2px); width: calc({{ $lebar }}% - 4px);">
                                        <p class="font-semibold">{{ $fmt($e->mulai) }}-{{ $fmt($e->selesai) }}</p>
                                        <p class="truncate font-medium">{{ $e->mapel }}</p>
                                        @if ($mode === 'kelas')
                                            <p class="truncate">{{ $e->guru }}</p>
                                            <p class="truncate opacity-75">{{ $e->ruang }}</p>
                                        @else
                                            <p class="truncate">Kelas {{ $e->kelas }}</p>
                                            <p class="truncate opacity-75">
                                                {{ $e->ruang }}{{ $sendiri ? '' : ' - ' . $e->unit }}</p>
                                        @endif
                                        </{{ $tag }}>
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            @if ($kosong)
                <p class="mt-3 text-sm text-slate-500">
                    @if ($mode === 'kelas')
                        Belum ada jadwal untuk kelas ini.
                    @else
                        Belum ada jadwal untuk guru ini di tahun ajaran aktif.
                    @endif
                </p>
            @endif

            @if ($mode === 'guru')
                <p class="mt-3 text-xs text-slate-500">
                    Menampilkan seluruh sesi guru di tahun ajaran aktif tiap unit, termasuk unit lain. Slot unit lain
                    hanya bisa dilihat dan diubah oleh Admin Unit yang bersangkutan.
                </p>
            @endif
        @endif
    @endif
</x-app-layout>
