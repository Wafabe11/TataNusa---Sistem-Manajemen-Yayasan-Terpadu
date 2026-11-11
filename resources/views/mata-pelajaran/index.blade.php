@php
    $readOnly = auth()->user()->isUnitReadOnly();
    $sebutan = $universitas ? 'Mata Kuliah' : 'Mata Pelajaran';
@endphp

<x-app-layout>
    <x-slot name="header">{{ $sebutan }}</x-slot>

    <x-slot name="actions">
        @unless ($readOnly)
            <x-btn :href="route('mata-pelajaran.create')">
                <x-heroicon-o-plus class="h-4 w-4" /> Tambah
            </x-btn>
        @endunless
    </x-slot>

    <x-flash />

    <p class="mb-4 text-sm text-ink-soft">Unit: <span class="font-medium text-ink">{{ $unit?->nama ?? '-' }}</span></p>

    <form method="GET" action="{{ route('mata-pelajaran.index') }}" class="mb-4 flex flex-wrap items-center gap-2">
        <div class="w-full sm:w-72">
            <label for="q" class="sr-only">Cari {{ strtolower($sebutan) }}</label>
            <x-input name="q" type="search" :value="request('q')" placeholder="Cari kode atau nama" />
        </div>
        <x-btn type="submit" variant="secondary">Cari</x-btn>
    </form>

    <x-data-table :caption="'Daftar ' . strtolower($sebutan)">
        <x-slot name="head">
            <x-th>Kode</x-th>
            <x-th>Nama</x-th>
            <x-th>{{ $universitas ? 'SKS' : 'Jam/minggu' }}</x-th>
            <x-th>Status</x-th>
            @unless ($readOnly)
                <x-th right>Aksi</x-th>
            @endunless
        </x-slot>

        @forelse ($items as $m)
            <tr class="{{ $m->is_active ? '' : 'bg-canvas text-ink-soft' }}">
                <x-td class="font-mono">{{ $m->kode }}</x-td>
                <x-td class="font-medium {{ $m->is_active ? 'text-ink' : '' }}">{{ $m->nama }}</x-td>
                <x-td>{{ ($universitas ? $m->sks : $m->jam_per_minggu) ?? '-' }}</x-td>
                <x-td>
                    <x-badge :variant="$m->is_active ? 'success' : 'neutral'">{{ $m->is_active ? 'Aktif' : 'Nonaktif' }}</x-badge>
                </x-td>
                @unless ($readOnly)
                    <x-td class="whitespace-nowrap">
                        <div class="flex flex-wrap items-center justify-end gap-1">
                            <x-btn :href="route('mata-pelajaran.edit', $m)" variant="ghost" size="sm">Ubah</x-btn>

                            <x-action-form method="PATCH" :action="route('mata-pelajaran.status', $m)" :confirm-title="$m->is_active ? 'Nonaktifkan?' : 'Aktifkan?'" :confirm-message="$m->is_active
                                ? $m->nama .
                                    ' tidak akan muncul di pilihan penugasan baru. Data yang sudah memakainya tetap tersimpan.'
                                : $m->nama . ' akan muncul kembali di pilihan penugasan.'"
                                :confirm-label="$m->is_active ? 'Nonaktifkan' : 'Aktifkan'">
                                <x-btn type="submit" size="sm" :variant="$m->is_active ? 'ghost-warning' : 'ghost-success'">
                                    {{ $m->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </x-btn>
                            </x-action-form>

                            <x-action-form method="DELETE" :action="route('mata-pelajaran.destroy', $m)" confirm-title="Hapus permanen?"
                                :confirm-message="$m->nama .
                                    ' dihapus permanen dan tidak bisa dikembalikan. Yang sudah dipakai penugasan atau jadwal tidak bisa dihapus, dan sebaiknya cukup dinonaktifkan.'" confirm-label="Hapus permanen" :danger="true" :type-to-confirm="$m->kode">
                                <x-btn type="submit" size="sm" variant="ghost-danger">Hapus</x-btn>
                            </x-action-form>
                        </div>
                    </x-td>
                @endunless
            </tr>
        @empty
            <x-empty-row :cols="$readOnly ? 4 : 5">
                @if (request('q'))
                    Tidak ada data yang cocok dengan pencarian.
                @elseif ($readOnly)
                    Belum ada data di unit ini.
                @else
                    Belum ada data. Klik "Tambah" untuk membuat yang pertama.
                @endif
            </x-empty-row>
        @endforelse
    </x-data-table>
</x-app-layout>
