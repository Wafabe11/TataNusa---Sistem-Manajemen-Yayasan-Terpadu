@php $readOnly = auth()->user()->isUnitReadOnly(); @endphp

<x-app-layout>
    <x-slot name="header">Penugasan Mengajar</x-slot>

    <x-slot name="actions">
        @if (!$readOnly && $dipilih)
            <x-btn :href="route('penugasan-mengajar.create', ['ta' => $dipilih->id])">
                <x-heroicon-o-plus class="h-4 w-4" /> Tambah penugasan
            </x-btn>
        @endif
    </x-slot>

    <x-flash />

    @if ($tahunAjarans->isEmpty())
        <x-alert>
            Belum ada tahun ajaran di unit ini. Penugasan selalu terikat pada satu tahun ajaran, jadi buat dulu di menu
            <a href="{{ route('tahun-ajaran.index') }}" class="font-semibold underline">Tahun Ajaran</a>.
        </x-alert>
    @else
        <p class="mb-4 text-sm text-ink-soft">
            Unit: <span class="font-medium text-ink">{{ $unit?->nama ?? '-' }}</span> &middot; {{ $items->total() }}
            penugasan
        </p>

        <form method="GET" action="{{ route('penugasan-mengajar.index') }}"
            class="mb-4 flex flex-wrap items-center gap-2">
            <div class="w-full sm:w-64">
                <label for="ta" class="sr-only">Tahun ajaran</label>
                <x-select name="ta">
                    @foreach ($tahunAjarans as $t)
                        <option value="{{ $t->id }}" @selected($dipilih->id === $t->id)>
                            {{ $t->nama }}{{ $t->is_active ? ' (aktif)' : ' (arsip)' }}
                        </option>
                    @endforeach
                </x-select>
            </div>
            <div class="w-full sm:w-72">
                <label for="q" class="sr-only">Cari penugasan</label>
                <x-input name="q" type="search" :value="request('q')"
                    placeholder="Cari guru, mata pelajaran, atau kelas" />
            </div>
            <x-btn type="submit" variant="secondary">Terapkan</x-btn>
        </form>

        <x-data-table caption="Daftar penugasan mengajar">
            <x-slot name="head">
                <x-th>Guru / Dosen</x-th>
                <x-th>Mata pelajaran</x-th>
                <x-th>Kelas</x-th>
                <x-th>Beban</x-th>
                <x-th>Status</x-th>
                @unless ($readOnly)
                    <x-th right>Aksi</x-th>
                @endunless
            </x-slot>

            @forelse ($items as $p)
                @php $m = $p->mataPelajaran; @endphp
                <tr class="{{ $p->is_active ? '' : 'bg-canvas text-ink-soft' }}">
                    <x-td class="font-medium {{ $p->is_active ? 'text-ink' : '' }}">{{ $p->guru->nama_lengkap }}</x-td>
                    <x-td>
                        {{ $m->nama }}
                        <span class="ml-1 font-mono text-xs text-ink-soft">{{ $m->kode }}</span>
                    </x-td>
                    <x-td>{{ $p->kelas->nama }}</x-td>
                    <x-td>
                        @if ($m->sks)
                            {{ $m->sks }} SKS
                        @elseif ($m->jam_per_minggu)
                            {{ $m->jam_per_minggu }} jam/minggu
                        @else
                            -
                        @endif
                    </x-td>
                    <x-td>
                        <x-badge :variant="$p->is_active ? 'success' : 'neutral'">{{ $p->is_active ? 'Aktif' : 'Nonaktif' }}</x-badge>
                    </x-td>
                    @unless ($readOnly)
                        @php $ringkas = $p->guru->nama_lengkap . ', ' . $m->nama . ', kelas ' . $p->kelas->nama; @endphp
                        <x-td class="whitespace-nowrap">
                            <div class="flex flex-wrap items-center justify-end gap-1">
                                <x-action-form method="PATCH" :action="route('penugasan-mengajar.status', $p)" :confirm-title="$p->is_active ? 'Nonaktifkan penugasan?' : 'Aktifkan penugasan?'" :confirm-message="$ringkas .
                                    ($p->is_active
                                        ? ' tidak akan muncul di pilihan jadwal baru. Jadwal yang sudah ada tetap tersimpan.'
                                        : ' akan muncul kembali di pilihan jadwal.')"
                                    :confirm-label="$p->is_active ? 'Nonaktifkan' : 'Aktifkan'">
                                    <x-btn type="submit" size="sm" :variant="$p->is_active ? 'ghost-warning' : 'ghost-success'">
                                        {{ $p->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </x-btn>
                                </x-action-form>

                                <x-action-form method="DELETE" :action="route('penugasan-mengajar.destroy', $p)" confirm-title="Hapus penugasan?"
                                    :confirm-message="$ringkas .
                                        ' dihapus dari daftar. Penugasan yang sudah dipakai jadwal tidak bisa dihapus, dan sebaiknya cukup dinonaktifkan.'" confirm-label="Hapus penugasan" :danger="true">
                                    <x-btn type="submit" size="sm" variant="ghost-danger">Hapus</x-btn>
                                </x-action-form>
                            </div>
                        </x-td>
                    @endunless
                </tr>
            @empty
                <x-empty-row :cols="$readOnly ? 5 : 6">
                    @if (request('q'))
                        Tidak ada penugasan yang cocok dengan pencarian.
                    @elseif ($readOnly)
                        Belum ada penugasan di tahun ajaran ini.
                    @else
                        Belum ada penugasan di tahun ajaran ini. Klik "Tambah penugasan" untuk membuat yang pertama.
                    @endif
                </x-empty-row>
            @endforelse
        </x-data-table>

        <div class="mt-4">{{ $items->links() }}</div>
    @endif
</x-app-layout>
