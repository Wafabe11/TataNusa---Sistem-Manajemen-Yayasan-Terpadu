@php $readOnly = auth()->user()->isUnitReadOnly(); @endphp

<x-app-layout>
    <x-slot name="header">Guru & Akun</x-slot>

    <x-slot name="actions">
        @unless ($readOnly)
            <x-btn :href="route('guru.create')">
                <x-heroicon-o-plus class="h-4 w-4" /> Tambah guru
            </x-btn>
        @endunless
    </x-slot>

    <x-flash />

    @if (session('credentials'))
        @include('admin-unit._credentials', ['c' => session('credentials')])
    @endif

    <p class="mb-4 text-sm text-ink-soft">Unit: <span class="font-medium text-ink">{{ $unit?->nama ?? '-' }}</span></p>

    <form method="GET" action="{{ route('guru.index') }}" class="mb-4 flex flex-wrap items-center gap-2">
        <div class="w-full sm:w-72">
            <label for="q" class="sr-only">Cari guru</label>
            <x-input name="q" type="search" :value="request('q')" placeholder="Cari nama atau NIP/NIDN" />
        </div>
        <x-btn type="submit" variant="secondary">Cari</x-btn>
    </form>

    <x-data-table caption="Daftar guru dan dosen">
        <x-slot name="head">
            <x-th>Nama</x-th>
            <x-th>Username</x-th>
            <x-th>Email</x-th>
            <x-th>Telepon</x-th>
            <x-th>Status</x-th>
            @unless ($readOnly)
                <x-th right>Aksi</x-th>
            @endunless
        </x-slot>

        @forelse ($assignments as $a)
            @php
                $g = $a->guru;
                $akun = $g->user;
            @endphp
            <tr class="{{ $a->is_active ? '' : 'bg-canvas text-ink-soft' }}">
                <x-td>
                    <p class="font-medium {{ $a->is_active ? 'text-ink' : '' }}">{{ $g->nama_lengkap }}</p>
                    @if ($g->nip_nidn)
                        <p class="text-xs text-ink-soft">{{ $g->nip_nidn }}</p>
                    @endif
                </x-td>
                <x-td class="font-mono">{{ $akun?->username ?? '-' }}</x-td>
                <x-td class="break-all">{{ $g->email }}</x-td>
                <x-td>{{ $g->no_telepon ?: '-' }}</x-td>
                <x-td>
                    <div class="flex flex-wrap gap-1">
                        <x-badge :variant="$a->is_active ? 'success' : 'neutral'">{{ $a->is_active ? 'Aktif' : 'Nonaktif' }}</x-badge>
                        @if ($akun?->must_change_password)
                            <x-badge variant="warning">Belum ganti password</x-badge>
                        @endif
                    </div>
                </x-td>
                @unless ($readOnly)
                    <x-td class="whitespace-nowrap">
                        <div class="flex flex-wrap items-center justify-end gap-1">
                            <x-btn :href="route('guru.edit', $g)" variant="ghost" size="sm">Ubah</x-btn>

                            <x-action-form :action="route('guru.reset', $g)" confirm-title="Reset password?" :confirm-message="'Password lama ' .
                                $g->nama_lengkap .
                                ' tidak berlaku lagi dan sesi login guru ini diakhiri. Password sementara yang baru ditampilkan satu kali.'"
                                confirm-label="Reset password">
                                <x-btn type="submit" size="sm" variant="ghost">Reset password</x-btn>
                            </x-action-form>

                            <x-action-form method="PATCH" :action="route('guru.toggle', $g)" :confirm-title="$a->is_active ? 'Nonaktifkan guru di unit ini?' : 'Aktifkan guru di unit ini?'" :confirm-message="$a->is_active
                                ? $g->nama_lengkap .
                                    ' dinonaktifkan di unit ini. Kalau tidak ada unit aktif lain, akun login guru juga tidak bisa dipakai.'
                                : $g->nama_lengkap . ' akan aktif kembali di unit ini.'"
                                :confirm-label="$a->is_active ? 'Nonaktifkan' : 'Aktifkan'">
                                <x-btn type="submit" size="sm" :variant="$a->is_active ? 'ghost-warning' : 'ghost-success'">
                                    {{ $a->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </x-btn>
                            </x-action-form>

                            <x-action-form method="DELETE" :action="route('guru.destroy', $g)" confirm-title="Hapus guru permanen?"
                                :confirm-message="$g->nama_lengkap .
                                    ' dihapus permanen dan tidak bisa dikembalikan. Guru yang sudah memiliki riwayat data (penugasan, jadwal) tidak bisa dihapus, dan sebaiknya cukup dinonaktifkan.'" confirm-label="Hapus permanen" :danger="true" :type-to-confirm="$akun?->username ?? $g->nama_lengkap">
                                <x-btn type="submit" size="sm" variant="ghost-danger">Hapus</x-btn>
                            </x-action-form>
                        </div>
                    </x-td>
                @endunless
            </tr>
        @empty
            <x-empty-row :cols="$readOnly ? 5 : 6">
                @if (request('q'))
                    Tidak ada guru yang cocok dengan pencarian.
                @elseif ($readOnly)
                    Belum ada guru di unit ini.
                @else
                    Belum ada guru di unit ini. Klik "Tambah guru" untuk membuat yang pertama.
                @endif
            </x-empty-row>
        @endforelse
    </x-data-table>
</x-app-layout>
