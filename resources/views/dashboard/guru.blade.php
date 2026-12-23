@php
    $jam = fn($t) => substr($t, 0, 5);
    $durasi = function (int $menit) {
        $j = intdiv($menit, 60);
        $m = $menit % 60;

        return trim(($j ? "{$j} jam" : '') . ' ' . ($m ? "{$m} menit" : '')) ?: '0 menit';
    };
    $jamMinggu = number_format($menitMinggu / 60, 1, ',', '.') . ' jam';
@endphp

<x-app-layout>
    <x-slot name="header">Dashboard</x-slot>

    @unless ($guruTertaut)
        <x-alert class="mb-5">
            Akun Anda belum tertaut ke data guru, jadi jadwal belum bisa ditampilkan. Hubungi Admin Unit Anda.
        </x-alert>
    @endunless

    @foreach ($periodeHariIni as $pr)
        <x-alert variant="info" class="mb-5">
            Hari ini: <strong>{{ $pr->nama }}</strong>. Jadwal reguler dihentikan, hanya jadwal khusus yang berlaku.
        </x-alert>
    @endforeach

    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
        <x-stat-card class="xl:col-span-4" label="Sesi hari ini" :value="$sesiHariIni->count()" icon="calendar-days" />
        <x-stat-card class="xl:col-span-4" label="Sesi minggu ini" :value="$jumlahMinggu" icon="rectangle-stack"
            color="bg-sky-100 text-sky-700" />
        <x-stat-card class="md:col-span-2 xl:col-span-4" label="Jam mengajar minggu ini" :value="$jamMinggu"
            icon="clock" color="bg-amber-100 text-amber-700" />

        <x-card flush class="overflow-hidden md:col-span-2 xl:col-span-8">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-line px-5 py-4">
                <h2 class="text-base font-semibold text-ink">Jadwal mengajar hari ini</h2>
                <x-btn :href="route('jadwal-saya.index')" variant="ghost" size="sm">Lihat jadwal lengkap</x-btn>
            </div>

            @if ($hariIniMinggu)
                <p class="px-5 py-4 text-sm text-ink-soft">Hari ini hari Minggu, tidak ada jadwal.</p>
            @elseif ($sesiHariIni->isEmpty())
                <p class="px-5 py-4 text-sm text-ink-soft">Tidak ada sesi mengajar hari ini.</p>
            @else
                <ul class="divide-y divide-line">
                    @foreach ($sesiHariIni as $e)
                        <li class="flex gap-4 px-5 py-4">
                            <div class="w-20 flex-none">
                                <p class="text-sm font-semibold text-ink">{{ $jam($e->jam_mulai) }}</p>
                                <p class="text-sm text-ink-soft">{{ $jam($e->jam_selesai) }}</p>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="font-medium text-ink">{{ $e->mapel }}</p>
                                <p class="text-sm text-ink-soft">Kelas {{ $e->kelas }} &middot; {{ $e->ruang }}
                                    &middot; {{ $e->unit }}</p>
                                @if ($e->tipe === 'khusus')
                                    <p class="mt-1.5 flex flex-wrap items-center gap-2 text-sm">
                                        <x-badge variant="info">Jadwal khusus</x-badge>
                                        <span class="text-ink-soft">{{ $e->keterangan }}</span>
                                    </p>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif

            <p class="border-t border-line px-5 py-3 text-xs text-ink-soft">
                Absensi dan jurnal pembelajaran akan muncul di sini setelah fiturnya tersedia.
            </p>
        </x-card>

        <x-card flush class="overflow-hidden md:col-span-2 xl:col-span-4">
            <h2 class="border-b border-line px-5 py-4 text-base font-semibold text-ink">Minggu ini</h2>
            <ul class="divide-y divide-line">
                @foreach ($ringkasanMinggu as $r)
                    <li class="flex items-center justify-between gap-2 px-5 py-3 text-sm">
                        <span class="flex items-center gap-2 text-ink-soft">
                            {{ $r['label'] }}
                            @if ($r['hariIni'])
                                <x-badge variant="success">Hari ini</x-badge>
                            @endif
                        </span>
                        <span class="font-medium text-ink">{{ $r['jumlah'] }} sesi</span>
                    </li>
                @endforeach
            </ul>
        </x-card>
    </div>
</x-app-layout>
