<x-app-layout>
    <x-slot name="header">Dashboard Unit</x-slot>

    @php
        // DATA CONTOH. Diganti query database setelah jadwal dan absensi ada (langkah 4-5).
        $jadwal = [
            ['jam' => '07.00 - 08.30', 'guru' => 'Guru A', 'kelas' => '7A', 'mapel' => 'Matematika', 'sudah' => true],
            ['jam' => '08.30 - 10.00', 'guru' => 'Guru A', 'kelas' => '7B', 'mapel' => 'Matematika', 'sudah' => true],
            ['jam' => '10.15 - 11.45', 'guru' => 'Guru B', 'kelas' => '8A', 'mapel' => 'IPA', 'sudah' => false],
            ['jam' => '12.30 - 14.00', 'guru' => 'Guru C', 'kelas' => '9C', 'mapel' => 'Bahasa Indonesia', 'sudah' => false],
        ];
        $sudah = collect($jadwal)->where('sudah', true)->count();
        $belum = collect($jadwal)->where('sudah', false)->count();
    @endphp

    <span class="mb-4 inline-flex rounded-full bg-amber-50 px-3 py-1 text-xs font-medium text-amber-700">
        Data contoh: belum terhubung ke database
    </span>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat-card label="Sudah diabsen" :value="$sudah" icon="check-circle" color="bg-green-100 text-green-600" />
        <x-stat-card label="Belum diabsen" :value="$belum" icon="clock" color="bg-amber-100 text-amber-600" />
        <x-stat-card label="Guru aktif" :value="18" icon="user-group" color="bg-sky-100 text-sky-600" />
        <x-stat-card label="Siswa aktif" :value="260" icon="users" />
    </div>

    <div class="mt-6 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-5 py-4">
            <h2 class="font-semibold text-slate-900">Pertemuan hari ini</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-left text-slate-500">
                    <tr>
                        <th class="px-5 py-3 font-medium">Jam</th>
                        <th class="px-5 py-3 font-medium">Guru</th>
                        <th class="px-5 py-3 font-medium">Kelas</th>
                        <th class="px-5 py-3 font-medium">Mata Pelajaran</th>
                        <th class="px-5 py-3 font-medium">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($jadwal as $j)
                        <tr>
                            <td class="whitespace-nowrap px-5 py-3">{{ $j['jam'] }}</td>
                            <td class="px-5 py-3">{{ $j['guru'] }}</td>
                            <td class="px-5 py-3">{{ $j['kelas'] }}</td>
                            <td class="px-5 py-3">{{ $j['mapel'] }}</td>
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