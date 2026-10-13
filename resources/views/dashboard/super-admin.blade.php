<x-app-layout>
    <x-slot name="header">Dashboard Yayasan</x-slot>

    @php
        // DATA CONTOH. Diganti query database setelah data master ada (langkah 3).
        $units = [
            ['nama' => 'SD A', 'guru' => 14, 'siswa' => 210, 'kelas' => 12, 'sudah' => 10, 'belum' => 2],
            ['nama' => 'SMP A', 'guru' => 18, 'siswa' => 260, 'kelas' => 9, 'sudah' => 7, 'belum' => 2],
            ['nama' => 'SMK A', 'guru' => 45, 'siswa' => 540, 'kelas' => 30, 'sudah' => 25, 'belum' => 5],
            ['nama' => 'Universitas A', 'guru' => 60, 'siswa' => 900, 'kelas' => 40, 'sudah' => 30, 'belum' => 10],
        ];
        $units = collect($units);
    @endphp

    <span class="mb-4 inline-flex rounded-full bg-amber-50 px-3 py-1 text-xs font-medium text-amber-700">
        Data contoh: belum terhubung ke database
    </span>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat-card label="Unit aktif" :value="$units->count()" icon="building-office-2" />
        <x-stat-card label="Total guru" :value="$units->sum('guru')" icon="user-group" color="bg-sky-100 text-sky-600" />
        <x-stat-card label="Total siswa" :value="$units->sum('siswa')" icon="users" color="bg-green-100 text-green-600" />
        <x-stat-card label="Belum diabsen hari ini" :value="$units->sum('belum')" icon="clock" color="bg-amber-100 text-amber-600" />
    </div>

    <div class="mt-6 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-5 py-4">
            <h2 class="font-semibold text-slate-900">Ringkasan per unit</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-left text-slate-500">
                    <tr>
                        <th class="px-5 py-3 font-medium">Unit</th>
                        <th class="px-5 py-3 font-medium">Guru</th>
                        <th class="px-5 py-3 font-medium">Siswa</th>
                        <th class="px-5 py-3 font-medium">Kelas</th>
                        <th class="px-5 py-3 font-medium">Diabsen hari ini</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($units as $u)
                        <tr>
                            <td class="px-5 py-3 font-medium text-slate-900">{{ $u['nama'] }}</td>
                            <td class="px-5 py-3">{{ $u['guru'] }}</td>
                            <td class="px-5 py-3">{{ $u['siswa'] }}</td>
                            <td class="px-5 py-3">{{ $u['kelas'] }}</td>
                            <td class="px-5 py-3">{{ $u['sudah'] }} dari {{ $u['sudah'] + $u['belum'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>