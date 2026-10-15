<x-app-layout>
    <x-slot name="header">Akun Admin Unit</x-slot>

    @if (session('status'))
        <div role="status" class="mb-4 rounded-xl bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('status') }}</div>
    @endif

    @if (session('error'))
            <div role="alert" class="mb-4 rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700">{{ session('error') }}</div>
    @endif

    @if (session('credentials'))
        @include('admin-unit._credentials', ['c' => session('credentials')])
    @endif

    <div class="mb-4 flex justify-end">
        <a href="{{ route('admin-unit.create') }}"
           class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
            <x-heroicon-o-plus class="h-4 w-4" /> Tambah akun
        </a>
    </div>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-left text-slate-500">
                    <tr>
                        <th class="px-5 py-3 font-medium">Nama</th>
                        <th class="px-5 py-3 font-medium">Username</th>
                        <th class="px-5 py-3 font-medium">Email</th>
                        <th class="px-5 py-3 font-medium">Unit</th>
                        <th class="px-5 py-3 font-medium">Status</th>
                        <th class="px-5 py-3 text-right font-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($admins as $a)
                        <tr class="{{ $a->is_active ? '' : 'bg-slate-50 text-slate-400' }}">
                            <td class="px-5 py-3 font-medium {{ $a->is_active ? 'text-slate-900' : '' }}">{{ $a->name }}</td>
                            <td class="px-5 py-3 font-mono">{{ $a->username }}</td>
                            <td class="px-5 py-3">{{ $a->email }}</td>
                            <td class="px-5 py-3">
                                {{ $a->unit?->nama ?? '-' }}
                                @if ($a->unit && ! $a->unit->is_active)
                                    <span class="ml-1 rounded-full bg-slate-200 px-2 py-0.5 text-xs text-slate-600">unit nonaktif</span>
                                @endif
                            </td>
                            <td class="px-5 py-3">
                                @if ($a->is_active)
                                    <span class="rounded-full bg-green-100 px-2.5 py-1 text-xs font-medium text-green-700">Aktif</span>
                                @else
                                    <span class="rounded-full bg-slate-200 px-2.5 py-1 text-xs font-medium text-slate-600">Nonaktif</span>
                                @endif
                                @if ($a->must_change_password)
                                    <span class="ml-1 rounded-full bg-amber-100 px-2.5 py-1 text-xs font-medium text-amber-700">Belum ganti password</span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-5 py-3 text-right">
                                <a href="{{ route('admin-unit.edit', $a) }}" class="font-medium text-indigo-600 hover:text-indigo-800">Ubah</a>

                                <form method="POST" action="{{ route('admin-unit.reset', $a) }}" class="ml-3 inline"
                                      onsubmit="return confirm(@js('Reset password ' . $a->name . '? Password lama tidak berlaku lagi dan sesi login akun ini diakhiri.'))">
                                    @csrf
                                    <button type="submit" class="font-medium text-slate-600 hover:text-slate-900">Reset password</button>
                                </form>

                                <form method="POST" action="{{ route('admin-unit.toggle', $a) }}" class="ml-3 inline"
                                      onsubmit="return confirm(@js(($a->is_active ? 'Nonaktifkan' : 'Aktifkan') . ' akun ' . $a->name . '?'))">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="font-medium {{ $a->is_active ? 'text-amber-600 hover:text-amber-800' : 'text-green-600 hover:text-green-800' }}">
                                        {{ $a->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('admin-unit.destroy', $a) }}" class="ml-3 inline"
                                      onsubmit="const v = prompt(@js('HAPUS PERMANEN akun ' . $a->name . '. Tindakan ini tidak bisa dibatalkan. Ketik username (' . $a->username . ') untuk melanjutkan:')); if (v === null) { return false; } this.konfirmasi.value = v;">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="konfirmasi" value="">
                                    <button type="submit" class="font-medium text-red-600 hover:text-red-800">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-slate-500">
                                Belum ada akun Admin Unit. Klik "Tambah akun" untuk membuat yang pertama.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>