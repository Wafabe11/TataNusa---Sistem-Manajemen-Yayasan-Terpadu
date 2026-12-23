@php
    $hariIni = \Carbon\Carbon::today()->toDateString();
    $sabtu = $senin->copy()->addDays(5);
    $mingguIni = \Carbon\Carbon::today()->startOfWeek(\Carbon\Carbon::MONDAY);

    $url = fn($tgl, $mode = null) => route(
        'jadwal-saya.index',
        array_filter([
            'minggu' => $tgl->toDateString(),
            'tampilan' => ($mode ?? $tampilan) === 'tabel' ? 'tabel' : null,
        ]),
    );

    $jam = fn($t) => substr($t, 0, 5);
    $fmt = fn(int $m) => sprintf('%02d:%02d', intdiv($m, 60), $m % 60);
    $durasi = function (int $menit) {
        $j = intdiv($menit, 60);
        $m = $menit % 60;

        return trim(($j ? "{$j} jam" : '') . ' ' . ($m ? "{$m} menit" : '')) ?: '0 menit';
    };

    $periodePekan = $periode->unique('id')->values();
@endphp

<x-app-layout>
    <x-slot name="header">Jadwal Saya</x-slot>

    @if (!$guruTertaut)
        <x-alert>
            Akun Anda belum tertaut ke data guru, jadi belum ada jadwal yang bisa ditampilkan. Hubungi Admin Unit Anda.
        </x-alert>
    @else
        <x-card class="mb-4 !p-4">
            <div class="flex flex-wrap items-center gap-3">
                <nav aria-label="Pilihan tampilan" class="inline-flex rounded-xl border border-line bg-white p-1 text-sm">
                    <a href="{{ $url($senin, 'agenda') }}" @if ($tampilan === 'agenda') aria-current="page" @endif
                        class="inline-flex min-h-[40px] items-center rounded-lg px-4 font-medium transition-colors {{ $tampilan === 'agenda' ? 'bg-primary-100 text-primary-800' : 'text-ink-soft hover:bg-primary-50 hover:text-ink' }}">Agenda</a>
                    <a href="{{ $url($senin, 'tabel') }}" @if ($tampilan === 'tabel') aria-current="page" @endif
                        class="inline-flex min-h-[40px] items-center rounded-lg px-4 font-medium transition-colors {{ $tampilan === 'tabel' ? 'bg-primary-100 text-primary-800' : 'text-ink-soft hover:bg-primary-50 hover:text-ink' }}">Tabel</a>
                </nav>

                <p class="ml-auto text-sm font-semibold text-ink">
                    {{ $senin->translatedFormat('d M') }} - {{ $sabtu->translatedFormat('d M Y') }}
                </p>
            </div>

            <div class="mt-3 flex flex-wrap items-center gap-2 border-t border-line pt-3">
                <x-btn :href="$url($senin->copy()->subWeek())" variant="secondary" size="sm" aria-label="Minggu sebelumnya">
                    <x-heroicon-o-chevron-left class="h-4 w-4" />
                </x-btn>
                <x-btn :href="$url($mingguIni)" variant="secondary" size="sm">Minggu ini</x-btn>
                <x-btn :href="$url($senin->copy()->addWeek())" variant="secondary" size="sm" aria-label="Minggu berikutnya">
                    <x-heroicon-o-chevron-right class="h-4 w-4" />
                </x-btn>

                <form method="GET" action="{{ route('jadwal-saya.index') }}" class="ml-auto flex items-center gap-2">
                    @if ($tampilan === 'tabel')
                        <input type="hidden" name="tampilan" value="tabel">
                    @endif
                    <label for="minggu" class="sr-only">Ke minggu yang memuat tanggal</label>
                    <x-input name="minggu" type="date" :value="$senin->toDateString()" class="!w-40" />
                    <x-btn type="submit" variant="secondary" size="sm">Buka</x-btn>
                </form>
            </div>
        </x-card>

        @foreach ($periodePekan as $pr)
            <x-alert variant="info" class="mb-3">
                <strong>{{ $pr->nama }}</strong>
                ({{ $banyakUnit ? $pr->unit . ', ' : '' }}{{ \Carbon\Carbon::parse($pr->tanggal_mulai)->translatedFormat('d M') }}
                sampai {{ \Carbon\Carbon::parse($pr->tanggal_selesai)->translatedFormat('d M Y') }})
                :
                jadwal reguler dihentikan{{ $pr->seluruh_unit ? '' : ' untuk kelas tertentu' }}. Hanya jadwal khusus
                yang berlaku.
            </x-alert>
        @endforeach

        <p class="mb-3 text-sm text-ink-soft">
            <span class="font-semibold text-ink">{{ $events->count() }} sesi</span> minggu ini, total
            {{ $durasi($totalMenit) }}
            @if ($banyakUnit)
                &middot; di {{ $events->pluck('unit_id')->unique()->count() }} unit
            @endif
        </p>

        @if ($tampilan === 'agenda')
            <div class="space-y-4">
                @foreach ($hariList as $h)
                    @php
                        $tgl = $tanggalHari[$h->value];
                        $t = $tgl->toDateString();
                        $sesi = $perTanggal->get($t, collect());
                        $prHari = \App\Support\JadwalGuru::periodePada($periode, $t);
                        $adalahHariIni = $t === $hariIni;
                    @endphp

                    <section aria-labelledby="hari-{{ $t }}">
                        <x-card flush class="overflow-hidden {{ $adalahHariIni ? '!border-primary-500' : '' }}">
                            <header
                                class="flex flex-wrap items-center justify-between gap-2 border-b border-line px-5 py-3">
                                <h2 id="hari-{{ $t }}" class="text-base font-semibold text-ink">
                                    {{ $h->label() }}, {{ $tgl->translatedFormat('d M Y') }}
                                </h2>
                                <p class="flex items-center gap-2 text-xs text-ink-soft">
                                    @if ($adalahHariIni)
                                        <x-badge variant="success">Hari ini</x-badge>
                                    @endif
                                    {{ $sesi->count() }} sesi
                                </p>
                            </header>

                            @if ($sesi->isEmpty())
                                <p class="px-5 py-4 text-sm text-ink-soft">
                                    Tidak ada sesi.
                                    @foreach ($prHari->unique('id') as $pr)
                                        {{ $pr->nama }}: jadwal reguler dihentikan.
                                    @endforeach
                                </p>
                            @else
                                <ul class="divide-y divide-line">
                                    @foreach ($sesi as $e)
                                        @php
                                            $khusus = $e->tipe === 'khusus';
                                            $hanyaLihat = in_array((int) $e->unit_id, $unitHanyaLihat, true);
                                        @endphp
                                        <li class="flex gap-4 px-5 py-4">
                                            <div class="w-20 flex-none">
                                                <p class="text-sm font-semibold text-ink">{{ $jam($e->jam_mulai) }}</p>
                                                <p class="text-sm text-ink-soft">{{ $jam($e->jam_selesai) }}</p>
                                                <p class="mt-1 text-xs text-ink-soft">
                                                    {{ $durasi(\App\Support\JadwalGuru::durasiMenit($e)) }}</p>
                                            </div>
                                            <div class="min-w-0 flex-1">
                                                <p class="font-medium text-ink">
                                                    {{ $e->mapel }}
                                                    <span
                                                        class="ml-1 font-mono text-xs text-ink-soft">{{ $e->kode }}</span>
                                                </p>
                                                <p class="text-sm text-ink-soft">
                                                    Kelas {{ $e->kelas }} &middot; {{ $e->ruang }}@if ($banyakUnit)
                                                        &middot; {{ $e->unit }}
                                                    @endif
                                                </p>
                                                @if ($khusus || $hanyaLihat)
                                                    <p class="mt-1.5 flex flex-wrap items-center gap-2 text-sm">
                                                        @if ($khusus)
                                                            <x-badge variant="info">Jadwal khusus</x-badge>
                                                            <span class="text-ink-soft">{{ $e->keterangan }}</span>
                                                        @endif
                                                        @if ($hanyaLihat)
                                                            <x-badge>Hanya lihat</x-badge>
                                                        @endif
                                                    </p>
                                                @endif
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </x-card>
                    </section>
                @endforeach
            </div>
        @else
            <p class="sr-only">
                Tampilan ini berupa tabel visual per hari. Pilih tampilan Agenda untuk daftar yang mudah dibaca pembaca
                layar.
            </p>

            <x-card flush class="overflow-hidden">
                <div class="overflow-x-auto overflow-y-hidden">
                    <div class="pb-3" style="min-width: 760px;">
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
                                            $top = ($e->mulai - $grid['awal']) * $grid['px'];
                                            $tinggi = max(($e->selesai - $e->mulai) * $grid['px'], 34);
                                            $kiri = ($e->lajur / $e->jumlah_lajur) * 100;
                                            $lebar = 100 / $e->jumlah_lajur;
                                            $judul =
                                                $fmt($e->mulai) .
                                                '-' .
                                                $fmt($e->selesai) .
                                                ' | ' .
                                                $e->mapel .
                                                ' | kelas ' .
                                                $e->kelas .
                                                ' | ruang ' .
                                                $e->ruang .
                                                ' | ' .
                                                $e->unit .
                                                ($khusus ? ' | Jadwal khusus: ' . $e->keterangan : '');
                                        @endphp
                                        <div role="listitem" title="{{ $judul }}" class="absolute"
                                            style="top: {{ $top }}px; height: {{ $tinggi - 2 }}px; left: calc({{ $kiri }}% + 2px); width: calc({{ $lebar }}% - 4px);">
                                            <div
                                                class="h-full overflow-hidden rounded-lg border-primary-500 bg-primary-100 px-1.5 py-1 text-xs leading-tight text-primary-900 {{ $khusus ? 'border-2 border-dashed' : 'border' }}">
                                                <p class="font-semibold">{{ $fmt($e->mulai) }}-{{ $fmt($e->selesai) }}
                                                    @if ($khusus)
                                                        &middot; Khusus
                                                    @endif
                                                </p>
                                                <p class="truncate font-medium">{{ $e->mapel }}</p>
                                                @if ($khusus)
                                                    <p class="truncate text-primary-800">{{ $e->keterangan }}</p>
                                                @endif
                                                <p class="truncate text-primary-800">Kelas {{ $e->kelas }} &middot;
                                                    {{ $e->ruang }}</p>
                                                @if ($banyakUnit)
                                                    <p class="truncate text-primary-800">{{ $e->unit }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </x-card>

            <p class="mt-3 flex items-center gap-1.5 text-xs text-ink-soft">
                <span aria-hidden="true"
                    class="h-3 w-3 rounded border-2 border-dashed border-primary-800 bg-white"></span>
                Jadwal khusus
            </p>
        @endif
    @endif
</x-app-layout>
