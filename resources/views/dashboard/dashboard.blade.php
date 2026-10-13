<x-app-layout>
    <x-slot name="header">Dashboard</x-slot>

    @php
        // DATA CONTOH. Diganti query database setelah tabel jadwal dan absensi ada (langkah 3-5).
        $stats = [
            ['label' => 'Pertemuan hari ini', 'value' => 6, 'icon' => 'calendar-days', 'color' => 'bg-indigo-100 text-indigo-600'],
            ['label' => 'Sudah diabsen', 'value' => 4, 'icon' => 'check-circle', 'color' => 'bg-green-100 text-green-600'],
            ['label' => 'Belum diabsen', 'value' => 2, 'icon' => 'clock', 'color' => 'bg-amber-100 text-amber-600'],
            ['label' => 'Guru aktif', 'value' => 18, 'icon' => 'user-group', 'color' => 'bg-sky-100 text-sky-600'],
        ];
        $jadwal = [
            ['jam' => '07.00 - 08.30', 'kelas' => '7A', 'mapel' => 'Matematika', 'ruang' => 'Ruang 1', 'sudah' => true],
            ['jam' => '08.30 - 10.00', 'kelas' => '7B', 'mapel' => 'Matematika', 'ruang' => 'Ruang 2', 'sudah' => true],
            ['jam' => '10.15 - 11.45', 'kelas' => '8A', 'mapel' => 'IPA', 'ruang' => 'Lab IPA', 'sudah' => false],
            ['jam' => '12.30 - 14.00', 'kelas' => '9C', 'mapel' => 'Bahasa Indonesia', 'ruang' => 'Ruang 5', 'sudah' => false],
        ];
    @endphp

    <span class="mb-4 inline-flex rounded-full bg-amber-50 px-3 py-1 text-xs font-medium text-amber-700">
        Data contoh: belum terhubung ke database
    </span>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($stats as $s)
            <div class="flex items-center gap-4 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex h-12 w-12 items-center justify-center rounded-full {{ $s['color'] }}">
                    <x-dynamic-component :component="'heroicon-o-' . $s['icon']" class="h-6 w-6" />
                </div>
                <div>
                    <p class="text-sm text-slate-500">{{ $s['label'] }}</p>
                    <p class="text-2xl font-bold text-slate-900">{{ $s['value'] }}</p>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-6 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-5 py-4">
            <h2 class="font-semibold text-slate-900">Jadwal hari ini</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-left text-slate-500">
                    <tr>
                        <th class="px-5 py-3 font-medium">Jam</th>
                        <th class="px-5 py-3 font-medium">Kelas</th>
                        <th class="px-5 py-3 font-medium">Mata Pelajaran</th>
                        <th class="px-5 py-3 font-medium">Ruang</th>
                        <th class="px-5 py-3 font-medium">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($jadwal as $j)
                        <tr>
                            <td class="whitespace-nowrap px-5 py-3">{{ $j['jam'] }}</td>
                            <td class="px-5 py-3">{{ $j['kelas'] }}</td>
                            <td class="px-5 py-3">{{ $j['mapel'] }}</td>
                            <td class="px-5 py-3">{{ $j['ruang'] }}</td>
                            <td class="px-5 py-3">
                                @if ($j['sudah'])
                                    <span class="rounded-full bg-green-100 px-2.5 py-1 text-xs font-medium text-green-700">Sudah diabsen</span>
                                @else
                                    <span class="rounded-full bg-amber-100 px-2.5 py-1 text-xs font-medium text-amber-700">Belum diabsen</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>