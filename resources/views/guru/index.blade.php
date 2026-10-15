@php $readOnly = auth()->user()->isUnitReadOnly(); @endphp

<x-app-layout>
    <x-slot name="header">Guru &amp; Akun</x-slot>

    @if (session('status'))
        <div role="status" class="mb-4 rounded-xl bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('status') }}</div>
    @endif

    @if (session('error'))
        <div role="alert" class="mb-4 rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700">{{ session('error') }}</div>
    @endif

    @if (session('credentials'))
        @include('admin-unit._credentials', ['c' => session('credentials')])
    @endif

    <p class="mb-4 text-sm text-slate-500">Unit: <span class="font-medium text-slate-700">{{ $unit?->nama ?? '-' }}</span></p>

    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <form method="GET" action="{{ route('guru.index') }}" class="flex gap-2">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama atau NIP/NIDN"
                   class="w-64 rounded-lg border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            <button type="submit" class="rounded-lg border border-slate-300 px-3 text-sm font-medium text-slate-700 hover:bg-slate-50">Cari</button>
        </form>

        @unless ($readOnly)
            <a href="{{ route('guru.create') }}"
               class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                <x-heroicon-o-plus class="h-4 w-4" /> Tambah guru
            </a>
        @endunless
    </div>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-left text-slate-500">
                    <tr>
                        <th class="px-5 py-3 font-medium">Nama</th>
                        <th class="px-5 py-3 font-medium">Username</th>
                        <th class="px-5 py-3 font-medium">Email</th>
                        <th class="px-5 py-3 font-medium">Telepon</th>
                        <th class="px-5 py-3 font-medium">Status</th>
                        @unless ($readOnly)
                            <th class="px-5 py-3 text-right font-medium">Aksi</th>
                        @endunless
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($assignments as $a)
                        @php $g = $a->guru; $akun = $g->user; @endphp
                        <tr class="{{ $a->is_active ? '' : 'bg-slate-50 text-slate-400' }}">
                            <td class="px-5 py-3">
                                <p class="font-medium {{ $a->is_active ? 'text-slate-900' : '' }}">{{ $g->nama_lengkap }}</p>
                                @if ($g->nip_nidn)
                                    <p class="text-xs text-slate-500">{{ $g->nip_nidn }}</p>
                                @endif
                            </td>
                            <td class="px-5 py-3 font-mono">{{ $akun?->username ?? '-' }}</td>
                            <td class="px-5 py-3">{{ $g->email }}</td>
                            <td class="px-5 py-3">{{ $g->no_telepon ?: '-' }}</td>
                            <td class="px-5 py-3">
                                @if ($a->is_active)
                                    <span class="rounded-full bg-green-100 px-2.5 py-1 text-xs font-medium text-green-700">Aktif</span>
                                @else
                                    <span class="rounded-full bg-slate-200 px-2.5 py-1 text-xs font-medium text-slate-600">Nonaktif</span>
                                @endif
                                @if ($akun?->must_change_password)
                                    <span class="ml-1 rounded-full bg-amber-100 px-2.5 py-1 text-xs font-medium text-amber-700">Belum ganti password</span>
                                @endif
                            </td>
                            @unless ($readOnly)
                                <td class="whitespace-nowrap px-5 py-3 text-right">
                                    <a href="{{ route('guru.edit', $g) }}" class="font-medium text-indigo-600 hover:text-indigo-800">Ubah</a>

                                    <form method="POST" action="{{ route('guru.reset', $g) }}" class="ml-3 inline"
                                          onsubmit="return confirm(@js('Reset password ' . $g->nama_lengkap . '? Password lama tidak berlaku lagi dan sesi login guru ini diakhiri.'))">
                                        @csrf
                                        <button type="submit" class="font-medium text-slate-600 hover:text-slate-900">Reset password</button>
                                    </form>

                                    <form method="POST" action="{{ route('guru.toggle', $g) }}" class="ml-3 inline"
                                          onsubmit="return confirm(@js(($a->is_active ? 'Nonaktifkan' : 'Aktifkan') . ' ' . $g->nama_lengkap . ' di unit ini?'))">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="font-medium {{ $a->is_active ? 'text-amber-600 hover:text-amber-800' : 'text-green-600 hover:text-green-800' }}">
                                            {{ $a->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>

                                    <form method="POST" action="{{ route('guru.destroy', $g) }}" class="ml-3 inline"
                                          onsubmit="const v = prompt(@js('HAPUS PERMANEN ' . $g->nama_lengkap . '. Tindakan ini tidak bisa dibatalkan. Ketik username (' . ($akun?->username ?? $g->nama_lengkap) . ') untuk melanjutkan:')); if (v === null) { return false; } this.konfirmasi.value = v;">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="konfirmasi" value="">
                                        <button type="submit" class="font-medium text-red-600 hover:text-red-800">Hapus</button>
                                    </form>
                                </td>
                            @endunless
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $readOnly ? 5 : 6 }}" class="px-5 py-10 text-center text-slate-500">
                                @if (request('q'))
                                    Tidak ada guru yang cocok dengan pencarian.
                                @elseif ($readOnly)
                                    Belum ada guru di unit ini.
                                @else
                                    Belum ada guru di unit ini. Klik "Tambah guru" untuk membuat yang pertama.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>