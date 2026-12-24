@php
    $user = auth()->user();

    // Jumlah permintaan penautan guru yang menunggu keputusan (hanya untuk Super Admin)
    $menunggu =
        $user->role === 'SUPER_ADMIN' ? \App\Models\PermintaanPenautan::where('status', 'MENUNGGU')->count() : 0;

    $roleLabel =
        [
            'SUPER_ADMIN' => 'Super Admin',
            'ADMIN_UNIT' => 'Admin Unit',
            'GURU' => 'Guru / Dosen',
        ][$user->role] ?? 'Pengguna';

    // Format item: [label, ikon, nama rute atau null, pola menu aktif (opsional)]
    $menus = match ($user->role) {
        'SUPER_ADMIN' => [
            [
                null,
                [
                    ['Dashboard', 'home', 'dashboard'],
                    ['Unit Pendidikan', 'building-office-2', 'unit-pendidikan.index', 'unit-pendidikan.*'],
                    ['Akun Admin Unit', 'key', 'admin-unit.index', 'admin-unit.*'],
                    ['Guru', 'user', 'guru-yayasan.index', 'guru-yayasan.*'],
                    [
                        'Permintaan Penautan' . ($menunggu > 0 ? " ({$menunggu})" : ''),
                        'link',
                        'permintaan-penautan.index',
                        'permintaan-penautan.*',
                    ],
                ],
            ],
            ['Pengawasan', [['Audit Absensi', 'shield-check', null], ['Laporan', 'chart-bar', null]]],
        ],
        'ADMIN_UNIT' => [
            [
                null,
                [
                    ['Dashboard', 'home', 'dashboard'],
                    [
                        'Jadwal',
                        'calendar-days',
                        null,
                        null,
                        [
                            ['Daftar', 'jadwal.index', ['jadwal.index', 'jadwal.create', 'jadwal.edit']],
                            ['Tabel Mingguan', 'jadwal.tabel', ['jadwal.tabel']],
                            ['Jadwal Khusus', 'jadwal-khusus.index', ['jadwal-khusus.*']],
                            ['Periode', 'periode.index', ['periode.*']],
                        ],
                    ],
                    ['Absensi', 'clipboard-document-check', null],
                    ['Riwayat Jurnal', 'document-text', null],
                    ['Laporan', 'chart-bar', null],
                ],
            ],
            [
                'Data Akademik',
                [
                    ['Tahun Ajaran', 'calendar', 'tahun-ajaran.index', 'tahun-ajaran.*'],
                    ['Guru & Akun', 'user', 'guru.index', 'guru.*'],
                    ['Siswa', 'users', 'siswa.index', 'siswa.*'],
                    ['Kelas', 'user-group', 'kelas.index', 'kelas.*'],
                    ['Mata Pelajaran', 'book-open', 'mata-pelajaran.index', 'mata-pelajaran.*'],
                    ['Ruang', 'map-pin', 'ruang.index', 'ruang.*'],
                    ['Penugasan Mengajar', 'link', 'penugasan-mengajar.index', 'penugasan-mengajar.*'],
                ],
            ],
        ],
        default => [
            [
                null,
                [
                    ['Dashboard', 'home', 'dashboard'],
                    ['Jadwal Saya', 'calendar-days', 'jadwal-saya.index', 'jadwal-saya.*'],
                    ['Absensi', 'clipboard-document-check', null],
                    ['Jurnal', 'document-text', null],
                ],
            ],
            ['Rekap', [['Rekap Kehadiran', 'chart-bar', null], ['Jam Mengajar', 'clock', null]]],
        ],
    };
@endphp

<aside :class="open ? 'translate-x-0 visible' : '-translate-x-full invisible'"
    class="fixed inset-y-0 left-0 z-40 flex w-64 flex-col border-r border-line bg-white transition-transform lg:visible lg:static lg:translate-x-0 view-transition-name:sidebar">

    <div class="flex items-center justify-between gap-3 px-5 py-5">
        <div class="flex items-center gap-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-primary-800 text-white">
                <x-heroicon-o-academic-cap class="h-6 w-6" />
            </div>
            <div class="leading-tight">
                <p class="text-sm font-bold text-ink">TataNusa</p>
                <p class="text-xs text-ink-soft">Sistem Akademik Terpadu</p>
            </div>
        </div>
        <button type="button" @click="open = false" aria-label="Tutup menu"
            class="inline-flex h-11 w-11 items-center justify-center rounded-xl text-ink-soft transition-colors hover:bg-primary-50 lg:hidden">
            <x-heroicon-o-x-mark class="h-5 w-5" />
        </button>
    </div>

    <nav aria-label="Menu utama" class="flex-1 space-y-1 overflow-y-auto px-3 py-2">
        @foreach ($menus as [$title, $items])
            @if ($title)
                <p class="px-3 pb-1 pt-5 text-xs font-semibold uppercase tracking-wide text-ink-muted">
                    {{ $title }}</p>
            @endif

            @foreach ($items as $item)
                @php
                    [$label, $icon] = $item;
                    $routeName = $item[2] ?? null;
                    $pattern = $item[3] ?? $routeName;
                    $anak = $item[4] ?? null;
                @endphp

                @if ($anak)
                    <x-sidebar-group :label="$label" :icon="$icon" :items="collect($anak)
                        ->map(
                            fn($c) => [
                                'label' => $c[0],
                                'url' => route($c[1]),
                                'aktif' => request()->routeIs(...$c[2]),
                            ],
                        )
                        ->all()" />
                @else
                    <x-sidebar-link :href="$routeName ? route($routeName) : null" :icon="$icon"
                        :active="(bool) ($pattern && request()->routeIs($pattern))">{{ $label }}</x-sidebar-link>
                @endif
            @endforeach
        @endforeach

        <p class="px-3 pb-1 pt-5 text-xs font-semibold uppercase tracking-wide text-ink-muted">Pengaturan</p>
        <x-sidebar-link :href="route('profile.edit')" icon="cog-6-tooth" :active="request()->routeIs('profile.*')">Profil</x-sidebar-link>
    </nav>

    <div class="border-t border-line p-3">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                class="flex min-h-[44px] w-full items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-ink-soft transition-colors hover:bg-primary-50 hover:text-ink">
                <x-heroicon-o-arrow-right-on-rectangle class="h-5 w-5 flex-none" />
                Keluar
            </button>
        </form>

        <div class="mt-1 flex items-center gap-3 px-3 pt-2">
            <div aria-hidden="true"
                class="flex h-9 w-9 flex-none items-center justify-center rounded-full bg-primary-100 text-sm font-semibold text-primary-800">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div class="min-w-0 leading-tight">
                <p class="truncate text-sm font-semibold text-ink">{{ $user->name }}</p>
                <p class="text-xs text-ink-soft">{{ $roleLabel }}</p>
            </div>
        </div>
    </div>
</aside>
