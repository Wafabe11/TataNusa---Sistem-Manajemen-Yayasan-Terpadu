@php $readOnly = auth()->user()->isUnitReadOnly(); @endphp

<x-app-layout>
    <x-slot name="header">Siswa / Mahasiswa</x-slot>

    <x-slot name="actions">
        @unless ($readOnly)
            <x-btn :href="route('siswa.create')">
                <x-heroicon-o-plus class="h-4 w-4" /> Tambah
            </x-btn>
        @endunless
    </x-slot>

    <x-flash />

    <p class="mb-4 text-sm text-ink-soft">
        Unit: <span class="font-medium text-ink">{{ $unit?->nama ?? '-' }}</span> &middot; {{ $items->total() }} data
    </p>

    <form method="GET" action="{{ route('siswa.index') }}" class="mb-4 flex flex-wrap items-center gap-2">
        <div class="w-full sm:w-72">
            <label for="q" class="sr-only">Cari siswa</label>
            <x-input name="q" type="search" :value="request('q')" placeholder="Cari nama atau NIS/NIM" />
        </div>
        <x-btn type="submit" variant="secondary">Cari</x-btn>
    </form>

    <x-data-table caption="Daftar siswa dan mahasiswa">
        <x-slot name="head">
            <x-th>NIS / NIM</x-th>
            <x-th>Nama</x-th>
            <x-th>L/P</x-th>
            <x-th>Kelas {{ $taAktif ? '(' . $taAktif->nama . ')' : '' }}</x-th>
            <x-th>Status</x-th>
            @unless ($readOnly)
                <x-th right>Aksi</x-th>
            @endunless
        </x-slot>

        @forelse ($items as $s)
            <tr class="{{ $s->is_active ? '' : 'bg-canvas text-ink-soft' }}">
                <x-td class="font-mono">{{ $s->nis_nim }}</x-td>
                <x-td class="font-medium {{ $s->is_active ? 'text-ink' : '' }}">{{ $s->nama_lengkap }}</x-td>
                <x-td>{{ $s->jenis_kelamin }}</x-td>
                <x-td>{{ $s->kelas->first()?->nama ?? '-' }}</x-td>
                <x-td>
                    <x-badge :variant="$s->is_active ? 'success' : 'neutral'">{{ $s->is_active ? 'Aktif' : 'Nonaktif' }}</x-badge>
                </x-td>
                @unless ($readOnly)
                    <x-td class="whitespace-nowrap">
                        <div class="flex flex-wrap items-center justify-end gap-1">
                            <x-btn :href="route('siswa.edit', $s)" variant="ghost" size="sm">Ubah</x-btn>

                            <x-action-form method="PATCH" :action="route('siswa.status', $s)" :confirm-title="$s->is_active ? 'Nonaktifkan siswa?' : 'Aktifkan siswa?'" :confirm-message="$s->is_active
                                ? $s->nama_lengkap .
                                    ' tidak akan muncul di pilihan anggota kelas baru. Keanggotaan yang sudah ada tetap tersimpan.'
                                : $s->nama_lengkap . ' akan muncul kembali di pilihan anggota kelas.'"
                                :confirm-label="$s->is_active ? 'Nonaktifkan' : 'Aktifkan'">
                                <x-btn type="submit" size="sm" :variant="$s->is_active ? 'ghost-warning' : 'ghost-success'">
                                    {{ $s->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </x-btn>
                            </x-action-form>

                            <x-action-form method="DELETE" :action="route('siswa.destroy', $s)" confirm-title="Hapus siswa permanen?"
                                :confirm-message="$s->nama_lengkap .
                                    ' dihapus permanen dan tidak bisa dikembalikan. Siswa yang sudah memiliki riwayat data (misalnya absensi) tidak bisa dihapus, dan sebaiknya cukup dinonaktifkan.'" confirm-label="Hapus permanen" :danger="true" :type-to-confirm="$s->nis_nim">
                                <x-btn type="submit" size="sm" variant="ghost-danger">Hapus</x-btn>
                            </x-action-form>
                        </div>
                    </x-td>
                @endunless
            </tr>
        @empty
            <x-empty-row :cols="$readOnly ? 5 : 6">
                @if (request('q'))
                    Tidak ada data yang cocok dengan pencarian.
                @elseif ($readOnly)
                    Belum ada siswa di unit ini.
                @else
                    Belum ada siswa. Klik "Tambah" untuk membuat yang pertama.
                @endif
            </x-empty-row>
        @endforelse
    </x-data-table>

    <div class="mt-4">{{ $items->links() }}</div>
</x-app-layout>
