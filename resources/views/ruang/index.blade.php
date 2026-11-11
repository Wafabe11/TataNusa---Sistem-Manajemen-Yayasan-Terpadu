@php $readOnly = auth()->user()->isUnitReadOnly(); @endphp

<x-app-layout>
    <x-slot name="header">Ruang</x-slot>

    <x-slot name="actions">
        @unless ($readOnly)
            <x-btn :href="route('ruang.create')">
                <x-heroicon-o-plus class="h-4 w-4" /> Tambah ruang
            </x-btn>
        @endunless
    </x-slot>

    <x-flash />

    <p class="mb-4 text-sm text-ink-soft">Unit: <span class="font-medium text-ink">{{ $unit?->nama ?? '-' }}</span></p>

    <x-data-table caption="Daftar ruang">
        <x-slot name="head">
            <x-th>Nama / kode</x-th>
            <x-th>Gedung</x-th>
            <x-th>Kapasitas</x-th>
            <x-th>Status</x-th>
            @unless ($readOnly)
                <x-th right>Aksi</x-th>
            @endunless
        </x-slot>

        @forelse ($items as $r)
            <tr class="{{ $r->is_active ? '' : 'bg-canvas text-ink-soft' }}">
                <x-td class="font-medium {{ $r->is_active ? 'text-ink' : '' }}">{{ $r->nama_kode }}</x-td>
                <x-td>{{ $r->gedung ?: '-' }}</x-td>
                <x-td>{{ $r->kapasitas ?: '-' }}</x-td>
                <x-td>
                    <x-badge :variant="$r->is_active ? 'success' : 'neutral'">{{ $r->is_active ? 'Aktif' : 'Nonaktif' }}</x-badge>
                </x-td>
                @unless ($readOnly)
                    <x-td class="whitespace-nowrap">
                        <div class="flex flex-wrap items-center justify-end gap-1">
                            <x-btn :href="route('ruang.edit', $r)" variant="ghost" size="sm">Ubah</x-btn>

                            <x-action-form method="PATCH" :action="route('ruang.status', $r)" :confirm-title="$r->is_active ? 'Nonaktifkan ruang?' : 'Aktifkan ruang?'" :confirm-message="$r->is_active
                                ? 'Ruang ' .
                                    $r->nama_kode .
                                    ' tidak akan muncul di pilihan jadwal baru. Jadwal yang sudah memakainya tetap tersimpan.'
                                : 'Ruang ' . $r->nama_kode . ' akan muncul kembali di pilihan jadwal.'"
                                :confirm-label="$r->is_active ? 'Nonaktifkan' : 'Aktifkan'">
                                <x-btn type="submit" size="sm" :variant="$r->is_active ? 'ghost-warning' : 'ghost-success'">
                                    {{ $r->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </x-btn>
                            </x-action-form>

                            <x-action-form method="DELETE" :action="route('ruang.destroy', $r)" confirm-title="Hapus ruang permanen?"
                                :confirm-message="'Ruang ' .
                                    $r->nama_kode .
                                    ' dihapus permanen dan tidak bisa dikembalikan. Ruang yang sudah dipakai jadwal tidak bisa dihapus, dan sebaiknya cukup dinonaktifkan.'" confirm-label="Hapus permanen" :danger="true" :type-to-confirm="$r->nama_kode">
                                <x-btn type="submit" size="sm" variant="ghost-danger">Hapus</x-btn>
                            </x-action-form>
                        </div>
                    </x-td>
                @endunless
            </tr>
        @empty
            <x-empty-row :cols="$readOnly ? 4 : 5">
                @if ($readOnly)
                    Belum ada ruang di unit ini.
                @else
                    Belum ada ruang. Klik "Tambah ruang" untuk membuat yang pertama.
                @endif
            </x-empty-row>
        @endforelse
    </x-data-table>
</x-app-layout>
