<x-app-layout>
    <x-slot name="header">Selamat Pagi</x-slot>

    @php
        // DATA CONTOH. Diganti query database setelah jadwal dan absensi ada (langkah 4-5).
        $hariIni = [
            ['jam' => '07.00 - 08.30', 'kelas' => '7A', 'mapel' => 'Matematika', 'ruang' => 'Ruang 1', 'sudah' => true],
            ['jam' => '08.30 - 10.00', 'kelas' => '7B', 'mapel' => 'Matematika', 'ruang' => 'Ruang 2', 'sudah' => false],
            ['jam' => '10.15 - 11.45', 'kelas' => '8A', 'mapel' => 'Matematika', 'ruang' => 'Ruang 4', 'sudah' => false],
        ];
        $mingguIni = ['Senin' => 3, 'Selasa' => 2, 'Rabu' => 3, 'Kamis' => 1, 'Jumat' => 2, 'Sabtu' => 0];
        $belum = collect($hariIni)->where('sudah', false)->count();
    @endphp

    <span class="mb-4 inline-flex rounded-full bg-amber-50 px-3 py-1 text-xs font-medium text-amber-700">
        Data contoh: belum terhubung ke database
    </span>

    <div class="grid gap-4 sm:grid-cols-3">
        <x-stat-card label="Jadwal hari ini" :value="count($hariIni)" icon="calendar-days" />
        <x-stat-card label="Belum diabsen" :value="$belum" icon="clock" color="bg-amber-100 text-amber-600" />
        <x-stat-card label="Pertemuan bulan ini" :value="22" icon="check-circle" color="bg-green-100 text-green-600" />
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm lg:col-span-2">
            <div class="border-b border-slate-200 px-5 py-4">
                <h2 class="font-semibold text-slate-900">Jadwal mengajar hari ini</h2>
            </div>
            <ul class="divide-y divide-slate-100">
                @foreach ($hariIni as $j)
                    <li class="flex flex-wrap items-center justify-between gap-3 px-5 py-4">
                        <div>
                            <p class="font-medium text-slate-900">{{ $j['mapel'] }} &middot; Kelas {{ $j['kelas'] }}</p>
                            <p class="text-sm text-slate-500">{{ $j['jam'] }} &middot; {{ $j['ruang'] }}</p>
                        </div>
                        @if ($j['sudah'])
                            <a href="#" class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm font-medium text-slate-700 hover:bg-slate-50">Lihat/Edit Absensi</a>
                        @else
                            <a href="#" class="rounded-lg bg-indigo-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-indigo-700">Mulai Pertemuan</a>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 px-5 py-4">
                <h2 class="font-semibold text-slate-900">Minggu ini</h2>
            </div>
            <ul class="divide-y divide-slate-100">
                @foreach ($mingguIni as $hari => $jumlah)
                    <li class="flex justify-between px-5 py-3 text-sm">
                        <span>{{ $hari }}</span>
                        <span class="font-medium text-slate-900">{{ $jumlah }} pertemuan</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</x-app-layout>