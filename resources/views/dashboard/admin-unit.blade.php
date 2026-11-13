@php
    // DATA CONTOH. Diganti query database setelah jadwal dan absensi tersedia.
    $jadwal = [
        ['jam' => '07.00 - 08.30', 'guru' => 'Guru A', 'kelas' => '7A', 'mapel' => 'Matematika', 'sudah' => true],
        ['jam' => '08.30 - 10.00', 'guru' => 'Guru A', 'kelas' => '7B', 'mapel' => 'Matematika', 'sudah' => true],
        ['jam' => '10.15 - 11.45', 'guru' => 'Guru B', 'kelas' => '8A', 'mapel' => 'IPA', 'sudah' => false],
        [
            'jam' => '12.30 - 14.00',
            'guru' => 'Guru C',
            'kelas' => '9C',
            'mapel' => 'Bahasa Indonesia',
            'sudah' => false,
        ],
    ];
    $sudah = collect($jadwal)->where('sudah', true)->count();
    $belum = collect($jadwal)->where('sudah', false)->count();
@endphp

<x-app-layout>
    <x-slot name="header">Dashboard Unit</x-slot>

    <x-alert variant="info" class="mb-5">
        Data contoh: angka di halaman ini belum terhubung ke database dan hanya menunjukkan tata letak.
    </x-alert>

    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
        <x-stat-card class="xl:col-span-3" label="Sudah diabsen" :value="$sudah" icon="check-circle"
            color="bg-emerald-100 text-emerald-700" />
        <x-stat-card class="xl:col-span-3" label="Belum diabsen" :value="$belum" icon="clock"
            color="bg-amber-100 text-amber-700" />
        <x-stat-card class="xl:col-span-3" label="Guru aktif" :value="18" icon="user-group" />
        <x-stat-card class="xl:col-span-3" label="Siswa aktif" :value="260" icon="users"
            color="bg-sky-100 text-sky-700" />

        <section aria-labelledby="judul-pertemuan" class="md:col-span-2 xl:col-span-8">
            <h2 id="judul-pertemuan" class="mb-3 text-base font-semibold text-ink">Pertemuan hari ini</h2>

            <x-data-table caption="Pertemuan hari ini (data contoh)">
                <x-slot name="head">
                    <x-th>Jam</x-th>
                    <x-th>Guru</x-th>
                    <x-th>Kelas</x-th>
                    <x-th>Mata pelajaran</x-th>
                    <x-th>Status</x-th>
                </x-slot>

                @foreach ($jadwal as $j)
                    <tr>
                        <x-td class="whitespace-nowrap font-medium text-ink">{{ $j['jam'] }}</x-td>
                        <x-td>{{ $j['guru'] }}</x-td>
                        <x-td>{{ $j['kelas'] }}</x-td>
                        <x-td>{{ $j['mapel'] }}</x-td>
                        <x-td>
                            <x-badge :variant="$j['sudah'] ? 'success' : 'warning'">{{ $j['sudah'] ? 'Sudah diabsen' : 'Belum diabsen' }}</x-badge>
                        </x-td>
                    </tr>
                @endforeach
            </x-data-table>
        </section>

        <x-card class="md:col-span-2 xl:col-span-4">
            <h2 class="text-base font-semibold text-ink">Pintasan</h2>
            <ul class="mt-3 space-y-1">
                <li>
                    <a href="{{ route('jadwal.index') }}"
                        class="flex min-h-[44px] items-center gap-3 rounded-xl px-3 text-sm font-medium text-primary-800 transition-colors hover:bg-primary-50">
                        <x-heroicon-o-calendar-days class="h-5 w-5 flex-none" /> Atur jadwal
                    </a>
                </li>
                <li>
                    <a href="{{ route('penugasan-mengajar.index') }}"
                        class="flex min-h-[44px] items-center gap-3 rounded-xl px-3 text-sm font-medium text-primary-800 transition-colors hover:bg-primary-50">
                        <x-heroicon-o-link class="h-5 w-5 flex-none" /> Penugasan mengajar
                    </a>
                </li>
                <li>
                    <a href="{{ route('tahun-ajaran.index') }}"
                        class="flex min-h-[44px] items-center gap-3 rounded-xl px-3 text-sm font-medium text-primary-800 transition-colors hover:bg-primary-50">
                        <x-heroicon-o-calendar class="h-5 w-5 flex-none" /> Tahun ajaran
                    </a>
                </li>
            </ul>
        </x-card>
    </div>
</x-app-layout>
