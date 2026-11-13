@php
    // DATA CONTOH. Diganti query database setelah data master dan absensi tersedia.
    $units = collect([
        ['nama' => 'SD A', 'guru' => 14, 'siswa' => 210, 'kelas' => 12, 'sudah' => 10, 'belum' => 2],
        ['nama' => 'SMP A', 'guru' => 18, 'siswa' => 260, 'kelas' => 9, 'sudah' => 7, 'belum' => 2],
        ['nama' => 'SMK A', 'guru' => 45, 'siswa' => 540, 'kelas' => 30, 'sudah' => 25, 'belum' => 5],
        ['nama' => 'Universitas A', 'guru' => 60, 'siswa' => 900, 'kelas' => 40, 'sudah' => 30, 'belum' => 10],
    ]);
@endphp

<x-app-layout>
    <x-slot name="header">Dashboard Yayasan</x-slot>

    <x-alert variant="info" class="mb-5">
        Data contoh: angka di halaman ini belum terhubung ke database dan hanya menunjukkan tata letak.
    </x-alert>

    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
        <x-stat-card class="xl:col-span-3" label="Unit aktif" :value="$units->count()" icon="building-office-2" />
        <x-stat-card class="xl:col-span-3" label="Total guru" :value="$units->sum('guru')" icon="user-group"
            color="bg-sky-100 text-sky-700" />
        <x-stat-card class="xl:col-span-3" label="Total siswa" :value="$units->sum('siswa')" icon="users"
            color="bg-emerald-100 text-emerald-700" />
        <x-stat-card class="xl:col-span-3" label="Belum diabsen hari ini" :value="$units->sum('belum')" icon="clock"
            color="bg-amber-100 text-amber-700" />

        <section aria-labelledby="judul-ringkasan" class="md:col-span-2 xl:col-span-8">
            <h2 id="judul-ringkasan" class="mb-3 text-base font-semibold text-ink">Ringkasan per unit</h2>

            <x-data-table caption="Ringkasan per unit (data contoh)">
                <x-slot name="head">
                    <x-th>Unit</x-th>
                    <x-th>Guru</x-th>
                    <x-th>Siswa</x-th>
                    <x-th>Kelas</x-th>
                    <x-th>Diabsen hari ini</x-th>
                </x-slot>

                @foreach ($units as $u)
                    <tr>
                        <x-td class="font-medium text-ink">{{ $u['nama'] }}</x-td>
                        <x-td>{{ $u['guru'] }}</x-td>
                        <x-td>{{ $u['siswa'] }}</x-td>
                        <x-td>{{ $u['kelas'] }}</x-td>
                        <x-td>{{ $u['sudah'] }} dari {{ $u['sudah'] + $u['belum'] }}</x-td>
                    </tr>
                @endforeach
            </x-data-table>
        </section>

        <x-card class="md:col-span-2 xl:col-span-4">
            <h2 class="text-base font-semibold text-ink">Pintasan</h2>
            <ul class="mt-3 space-y-1">
                <li>
                    <a href="{{ route('unit-pendidikan.index') }}"
                        class="flex min-h-[44px] items-center gap-3 rounded-xl px-3 text-sm font-medium text-primary-800 transition-colors hover:bg-primary-50">
                        <x-heroicon-o-building-office-2 class="h-5 w-5 flex-none" /> Kelola unit pendidikan
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin-unit.index') }}"
                        class="flex min-h-[44px] items-center gap-3 rounded-xl px-3 text-sm font-medium text-primary-800 transition-colors hover:bg-primary-50">
                        <x-heroicon-o-key class="h-5 w-5 flex-none" /> Kelola akun Admin Unit
                    </a>
                </li>
            </ul>
        </x-card>
    </div>
</x-app-layout>
