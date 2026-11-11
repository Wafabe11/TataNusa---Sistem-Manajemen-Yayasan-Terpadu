@php
    $readOnly = auth()->user()->isUnitReadOnly();
    $aktif = $items->firstWhere('is_active', true);
@endphp

<x-app-layout>
    <x-slot name="header">Tahun Ajaran</x-slot>

    <x-slot name="actions">
        @unless ($readOnly)
            <x-btn :href="route('tahun-ajaran.create')">
                <x-heroicon-o-plus class="h-4 w-4" /> Tambah tahun ajaran
            </x-btn>
        @endunless
    </x-slot>

    <x-flash />

    @unless ($aktif)
        <x-alert class="mb-4">
            Unit ini belum memiliki tahun ajaran aktif. Jadwal hanya bisa dibuat untuk tahun ajaran yang sedang aktif.
        </x-alert>
    @endunless

    <p class="mb-4 text-sm text-ink-soft">Unit: <span class="font-medium text-ink">{{ $unit?->nama ?? '-' }}</span></p>

    <x-data-table caption="Daftar tahun ajaran">
        <x-slot name="head">
            <x-th>Nama</x-th>
            <x-th>Mulai</x-th>
            <x-th>Selesai</x-th>
            <x-th>Status</x-th>
            @unless ($readOnly)
                <x-th right>Aksi</x-th>
            @endunless
        </x-slot>

        @forelse ($items as $t)
            <tr class="{{ $t->is_active ? '' : 'text-ink-soft' }}">
                <x-td class="font-medium {{ $t->is_active ? 'text-ink' : '' }}">{{ $t->nama }}</x-td>
                <x-td class="whitespace-nowrap">{{ $t->tanggal_mulai->translatedFormat('d M Y') }}</x-td>
                <x-td class="whitespace-nowrap">{{ $t->tanggal_selesai->translatedFormat('d M Y') }}</x-td>
                <x-td>
                    <x-badge :variant="$t->is_active ? 'success' : 'neutral'">{{ $t->is_active ? 'Aktif' : 'Arsip' }}</x-badge>
                </x-td>
                @unless ($readOnly)
                    @php
                        $pesanStatus = $t->is_active
                            ? 'Unit belum punya tahun ajaran aktif sampai Anda mengaktifkan yang lain, dan jadwal baru tidak bisa dibuat selama itu.'
                            : $t->nama .
                                ' akan menjadi tahun ajaran berjalan.' .
                                ($aktif ? ' ' . $aktif->nama . ' akan diarsipkan.' : '');
                    @endphp
                    <x-td class="whitespace-nowrap">
                        <div class="flex flex-wrap items-center justify-end gap-1">
                            <x-btn :href="route('tahun-ajaran.edit', $t)" variant="ghost" size="sm">Ubah</x-btn>

                            <x-action-form method="PATCH" :action="route('tahun-ajaran.status', $t)" :confirm-title="$t->is_active ? 'Arsipkan tahun ajaran?' : 'Aktifkan tahun ajaran?'" :confirm-message="$pesanStatus"
                                :confirm-label="$t->is_active ? 'Arsipkan' : 'Aktifkan'">
                                <x-btn type="submit" size="sm" :variant="$t->is_active ? 'ghost-warning' : 'ghost-success'">
                                    {{ $t->is_active ? 'Arsipkan' : 'Aktifkan' }}
                                </x-btn>
                            </x-action-form>

                            <x-action-form method="DELETE" :action="route('tahun-ajaran.destroy', $t)" confirm-title="Hapus tahun ajaran permanen?"
                                :confirm-message="$t->nama .
                                    ' dihapus permanen dan tidak bisa dikembalikan. Tahun ajaran yang sedang aktif atau sudah dipakai data lain (kelas, jadwal) tidak bisa dihapus.'" confirm-label="Hapus permanen" :danger="true" :type-to-confirm="$t->nama">
                                <x-btn type="submit" size="sm" variant="ghost-danger">Hapus</x-btn>
                            </x-action-form>
                        </div>
                    </x-td>
                @endunless
            </tr>
        @empty
            <x-empty-row :cols="$readOnly ? 4 : 5">
                @if ($readOnly)
                    Belum ada tahun ajaran di unit ini.
                @else
                    Belum ada tahun ajaran. Klik "Tambah tahun ajaran" untuk membuat yang pertama.
                @endif
            </x-empty-row>
        @endforelse
    </x-data-table>
</x-app-layout>
