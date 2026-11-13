@php
    // DATA CONTOH. Diganti query database setelah jadwal dan absensi tersedia.
    $hariIni = [
        ['jam' => '07.00 - 08.30', 'kelas' => '7A', 'mapel' => 'Matematika', 'ruang' => 'Ruang 1', 'sudah' => true],
        ['jam' => '08.30 - 10.00', 'kelas' => '7B', 'mapel' => 'Matematika', 'ruang' => 'Ruang 2', 'sudah' => false],
        ['jam' => '10.15 - 11.45', 'kelas' => '8A', 'mapel' => 'Matematika', 'ruang' => 'Ruang 4', 'sudah' => false],
    ];
    $mingguIni = ['Senin' => 3, 'Selasa' => 2, 'Rabu' => 3, 'Kamis' => 1, 'Jumat' => 2, 'Sabtu' => 0];
    $belum = collect($hariIni)->where('sudah', false)->count();
@endphp

<x-app-layout>
    <x-slot name="header">Dashboard</x-slot>

    <x-alert variant="info" class="mb-5">
        Data contoh: angka di halaman ini belum terhubung ke database. Absensi dan jurnal belum tersedia,
        jadi tombol "Mulai Pertemuan" belum aktif.
    </x-alert>

    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
        <x-stat-card class="xl:col-span-4" label="Jadwal hari ini" :value="count($hariIni)" icon="calendar-days" />
        <x-stat-card class="xl:col-span-4" label="Belum diabsen" :value="$belum" icon="clock"
            color="bg-amber-100 text-amber-700" />
        <x-stat-card class="md:col-span-2 xl:col-span-4" label="Pertemuan bulan ini" :value="22"
            icon="check-circle" color="bg-emerald-100 text-emerald-700" />

        <x-card flush class="overflow-hidden md:col-span-2 xl:col-span-8">
            <h2 class="border-b border-line px-5 py-4 text-base font-semibold text-ink">Jadwal mengajar hari ini</h2>

            <ul class="divide-y divide-line">
                @foreach ($hariIni as $j)
                    <li class="flex flex-wrap items-center justify-between gap-3 px-5 py-4">
                        <div>
                            <p class="font-medium text-ink">{{ $j['mapel'] }} &middot; Kelas {{ $j['kelas'] }}</p>
                            <p class="text-sm text-ink-soft">{{ $j['jam'] }} &middot; {{ $j['ruang'] }}</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <x-badge :variant="$j['sudah'] ? 'success' : 'warning'">{{ $j['sudah'] ? 'Sudah diabsen' : 'Belum diabsen' }}</x-badge>
                            {{-- TODO: aktifkan dan arahkan ke halaman absensi saat fitur absensi tersedia --}}
                            <x-btn size="sm" :variant="$j['sudah'] ? 'secondary' : 'primary'" disabled>
                                {{ $j['sudah'] ? 'Lihat/Edit Absensi' : 'Mulai Pertemuan' }}
                            </x-btn>
                        </div>
                    </li>
                @endforeach
            </ul>
        </x-card>

        <x-card flush class="overflow-hidden md:col-span-2 xl:col-span-4">
            <h2 class="border-b border-line px-5 py-4 text-base font-semibold text-ink">Minggu ini</h2>
            <ul class="divide-y divide-line">
                @foreach ($mingguIni as $hari => $jumlah)
                    <li class="flex justify-between px-5 py-3 text-sm">
                        <span class="text-ink-soft">{{ $hari }}</span>
                        <span class="font-medium text-ink">{{ $jumlah }} pertemuan</span>
                    </li>
                @endforeach
            </ul>
        </x-card>
    </div>
</x-app-layout>
