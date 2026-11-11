<x-app-layout>
    <x-slot name="header">Unit Pendidikan</x-slot>

    <x-slot name="actions">
        <x-btn :href="route('unit-pendidikan.create')">
            <x-heroicon-o-plus class="h-4 w-4" /> Tambah unit
        </x-btn>
    </x-slot>

    <x-flash />

    <form method="GET" action="{{ route('unit-pendidikan.index') }}" class="mb-4 flex flex-wrap items-center gap-2">
        <div class="w-full sm:w-56">
            <label for="jenjang" class="sr-only">Filter jenjang</label>
            <x-select name="jenjang">
                <option value="">Semua jenjang</option>
                @foreach ($jenjangs as $j)
                    <option value="{{ $j->value }}" @selected(request('jenjang') === $j->value)>{{ $j->label() }}</option>
                @endforeach
            </x-select>
        </div>
        <x-btn type="submit" variant="secondary">Terapkan</x-btn>
    </form>

    <x-data-table caption="Daftar unit pendidikan">
        <x-slot name="head">
            <x-th>Nama</x-th>
            <x-th>Jenjang</x-th>
            <x-th>Alamat</x-th>
            <x-th>Status</x-th>
            <x-th right>Aksi</x-th>
        </x-slot>

        @forelse ($units as $u)
            <tr class="{{ $u->is_active ? '' : 'bg-canvas text-ink-soft' }}">
                <x-td class="font-medium {{ $u->is_active ? 'text-ink' : '' }}">{{ $u->nama }}</x-td>
                <x-td>{{ $u->jenjang->label() }}</x-td>
                <x-td>{{ $u->alamat ?: '-' }}</x-td>
                <x-td>
                    <x-badge :variant="$u->is_active ? 'success' : 'neutral'">{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</x-badge>
                </x-td>
                <x-td class="whitespace-nowrap">
                    <div class="flex flex-wrap items-center justify-end gap-1">
                        <x-btn :href="route('unit-pendidikan.edit', $u)" variant="ghost" size="sm">Ubah</x-btn>

                        <x-action-form method="PATCH" :action="route('unit-pendidikan.toggle', $u)" :confirm-title="$u->is_active ? 'Nonaktifkan unit?' : 'Aktifkan unit?'" :confirm-message="$u->is_active
                            ? 'Unit ' .
                                $u->nama .
                                ' tidak akan muncul di pilihan baru. Admin Unit di unit ini tetap bisa login, tetapi hanya dapat melihat data.'
                            : 'Unit ' . $u->nama . ' akan aktif kembali dan Admin Unit-nya dapat mengubah data lagi.'"
                            :confirm-label="$u->is_active ? 'Nonaktifkan' : 'Aktifkan'">
                            <x-btn type="submit" size="sm" :variant="$u->is_active ? 'ghost-warning' : 'ghost-success'">
                                {{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                            </x-btn>
                        </x-action-form>
                    </div>
                </x-td>
            </tr>
        @empty
            <x-empty-row :cols="5">Belum ada unit pendidikan. Klik "Tambah unit" untuk membuat yang
                pertama.</x-empty-row>
        @endforelse
    </x-data-table>
</x-app-layout>
