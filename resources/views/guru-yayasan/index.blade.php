<x-app-layout>
    <x-slot name="header">Guru</x-slot>

    <x-flash />

    <p class="mb-4 text-sm text-ink-soft">
        <span class="font-medium text-ink">{{ $items->total() }}</span> guru di seluruh unit.
        Perubahan identitas dan reset password guru lintas unit dilakukan di sini.
    </p>

    <form method="GET" action="{{ route('guru-yayasan.index') }}" class="mb-4 flex flex-wrap items-center gap-2">
        <div class="w-full sm:w-80">
            <label for="q" class="sr-only">Cari guru</label>
            <x-input name="q" type="search" :value="request('q')" placeholder="Cari nama, NIP/NIDN, atau email" />
        </div>
        <x-btn type="submit" variant="secondary">Cari</x-btn>
    </form>

    <x-data-table caption="Daftar guru seluruh unit">
        <x-slot name="head">
            <x-th>Nama</x-th>
            <x-th>NIP / NIDN</x-th>
            <x-th>Email</x-th>
            <x-th>Unit</x-th>
            <x-th>Status</x-th>
            <x-th right>Aksi</x-th>
        </x-slot>

        @forelse ($items as $g)
            <tr class="{{ $g->is_active ? '' : 'bg-canvas text-ink-soft' }}">
                <x-td class="font-medium {{ $g->is_active ? 'text-ink' : '' }}">
                    {{ $g->nama_lengkap }}
                    <p class="text-xs font-normal text-ink-soft">{{ $g->user?->username ?? 'Tanpa akun' }}</p>
                </x-td>
                <x-td class="font-mono">{{ $g->nip_nidn ?? '-' }}</x-td>
                <x-td>{{ $g->email }}</x-td>
                <x-td>
                    <div class="flex flex-wrap gap-1">
                        @foreach ($g->assignments as $a)
                            <x-badge
                                :variant="$a->is_active ? 'success' : 'neutral'">{{ $a->unit->nama }}{{ $a->is_active ? '' : ' (nonaktif)' }}</x-badge>
                        @endforeach
                    </div>
                </x-td>
                <x-td>
                    <x-badge :variant="$g->is_active ? 'success' : 'neutral'">{{ $g->is_active ? 'Aktif' : 'Nonaktif' }}</x-badge>
                </x-td>
                <x-td class="whitespace-nowrap">
                    <div class="flex justify-end">
                        <x-btn :href="route('guru-yayasan.edit', $g)" variant="ghost" size="sm">Kelola</x-btn>
                    </div>
                </x-td>
            </tr>
        @empty
            <x-empty-row :cols="6">
                @if (request('q'))
                    Tidak ada guru yang cocok dengan pencarian.
                @else
                    Belum ada guru terdaftar.
                @endif
            </x-empty-row>
        @endforelse
    </x-data-table>

    <div class="mt-4">{{ $items->links() }}</div>
</x-app-layout>
