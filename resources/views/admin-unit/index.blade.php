<x-app-layout>
    <x-slot name="header">Akun Admin Unit</x-slot>

    <x-slot name="actions">
        <x-btn :href="route('admin-unit.create')">
            <x-heroicon-o-plus class="h-4 w-4" /> Tambah akun
        </x-btn>
    </x-slot>

    <x-flash />

    @if (session('credentials'))
        @include('admin-unit._credentials', ['c' => session('credentials')])
    @endif

    <x-data-table caption="Daftar akun Admin Unit">
        <x-slot name="head">
            <x-th>Nama</x-th>
            <x-th>Username</x-th>
            <x-th>Email</x-th>
            <x-th>Unit</x-th>
            <x-th>Status</x-th>
            <x-th right>Aksi</x-th>
        </x-slot>

        @forelse ($admins as $a)
            <tr class="{{ $a->is_active ? '' : 'bg-canvas text-ink-soft' }}">
                <x-td class="font-medium {{ $a->is_active ? 'text-ink' : '' }}">{{ $a->name }}</x-td>
                <x-td class="font-mono">{{ $a->username }}</x-td>
                <x-td class="break-all">{{ $a->email }}</x-td>
                <x-td>
                    {{ $a->unit?->nama ?? '-' }}
                    @if ($a->unit && !$a->unit->is_active)
                        <x-badge class="ml-1">Unit nonaktif</x-badge>
                    @endif
                </x-td>
                <x-td>
                    <div class="flex flex-wrap gap-1">
                        <x-badge :variant="$a->is_active ? 'success' : 'neutral'">{{ $a->is_active ? 'Aktif' : 'Nonaktif' }}</x-badge>
                        @if ($a->must_change_password)
                            <x-badge variant="warning">Belum ganti password</x-badge>
                        @endif
                    </div>
                </x-td>
                <x-td class="whitespace-nowrap">
                    <div class="flex flex-wrap items-center justify-end gap-1">
                        <x-btn :href="route('admin-unit.edit', $a)" variant="ghost" size="sm">Ubah</x-btn>

                        <x-action-form :action="route('admin-unit.reset', $a)" confirm-title="Reset password?" :confirm-message="'Password lama ' .
                            $a->name .
                            ' tidak berlaku lagi dan sesi login akun ini diakhiri. Password sementara yang baru ditampilkan satu kali.'"
                            confirm-label="Reset password">
                            <x-btn type="submit" size="sm" variant="ghost">Reset password</x-btn>
                        </x-action-form>

                        <x-action-form method="PATCH" :action="route('admin-unit.toggle', $a)" :confirm-title="$a->is_active ? 'Nonaktifkan akun?' : 'Aktifkan akun?'" :confirm-message="$a->is_active
                            ? 'Akun ' . $a->name . ' tidak akan bisa login sampai diaktifkan kembali.'
                            : 'Akun ' . $a->name . ' akan bisa login kembali.'"
                            :confirm-label="$a->is_active ? 'Nonaktifkan' : 'Aktifkan'">
                            <x-btn type="submit" size="sm" :variant="$a->is_active ? 'ghost-warning' : 'ghost-success'">
                                {{ $a->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                            </x-btn>
                        </x-action-form>

                        <x-action-form method="DELETE" :action="route('admin-unit.destroy', $a)" confirm-title="Hapus akun permanen?"
                            :confirm-message="'Akun ' .
                                $a->name .
                                ' dihapus permanen dan tidak bisa dikembalikan. Akun yang sudah memiliki riwayat data tidak bisa dihapus, dan sebaiknya cukup dinonaktifkan.'" confirm-label="Hapus permanen" :danger="true" :type-to-confirm="$a->username">
                            <x-btn type="submit" size="sm" variant="ghost-danger">Hapus</x-btn>
                        </x-action-form>
                    </div>
                </x-td>
            </tr>
        @empty
            <x-empty-row :cols="6">Belum ada akun Admin Unit. Klik "Tambah akun" untuk membuat yang
                pertama.</x-empty-row>
        @endforelse
    </x-data-table>
</x-app-layout>
