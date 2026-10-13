@php
    $user = auth()->user();
    $isAdmin = $user->isAdmin();
    $roleLabel = [
        'SUPER_ADMIN' => 'Super Admin',
        'ADMIN_UNIT' => 'Admin Unit',
        'GURU' => 'Guru / Dosen',
    ][$user->role] ?? 'Pengguna';
@endphp

<aside :class="open ? 'translate-x-0' : '-translate-x-full'"
       class="fixed inset-y-0 left-0 z-40 flex w-64 flex-col border-r border-slate-200 bg-white transition-transform lg:static lg:translate-x-0">

    <div class="flex items-center gap-3 px-5 py-5">
        <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-indigo-600 text-white">
            <x-heroicon-o-academic-cap class="h-6 w-6" />
        </div>
        <div class="leading-tight">
            <p class="text-sm font-bold text-slate-900">EduNexa</p>
            <p class="text-xs text-slate-500">Sistem Akademik Yayasan</p>
        </div>
    </div>

    <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-2">
        <x-sidebar-link :href="route('dashboard')" icon="home" :active="request()->routeIs('dashboard')">Dashboard</x-sidebar-link>
        <x-sidebar-link icon="calendar-days">Jadwal Mengajar</x-sidebar-link>
        <x-sidebar-link icon="clipboard-document-check">Absensi</x-sidebar-link>
        <x-sidebar-link icon="document-text">Materi &amp; Jurnal</x-sidebar-link>
        <x-sidebar-link icon="chart-bar">Rekap</x-sidebar-link>

        @if ($isAdmin)
            <p class="px-3 pb-1 pt-5 text-xs font-semibold uppercase tracking-wider text-slate-400">Data Akademik</p>
            <x-sidebar-link icon="user-group">Kelas</x-sidebar-link>
            <x-sidebar-link icon="book-open">Mata Pelajaran</x-sidebar-link>
            <x-sidebar-link icon="users">Siswa</x-sidebar-link>
            <x-sidebar-link icon="user">Guru</x-sidebar-link>
        @endif

        <p class="px-3 pb-1 pt-5 text-xs font-semibold uppercase tracking-wider text-slate-400">Pengaturan</p>
        <x-sidebar-link :href="route('profile.edit')" icon="cog-6-tooth" :active="request()->routeIs('profile.*')">Profil</x-sidebar-link>
    </nav>

    <div class="space-y-1 border-t border-slate-200 p-3">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-100">
                <x-heroicon-o-arrow-right-on-rectangle class="h-5 w-5" />
                Keluar
            </button>
        </form>
        <div class="flex items-center gap-3 px-3 pt-2">
            <div class="flex h-9 w-9 items-center justify-center rounded-full bg-indigo-100 text-sm font-semibold text-indigo-700">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div class="min-w-0 leading-tight">
                <p class="truncate text-sm font-semibold text-slate-800">{{ $user->name }}</p>
                <p class="text-xs text-slate-500">{{ $roleLabel }}</p>
            </div>
        </div>
    </div>
</aside>