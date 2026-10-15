@php $readOnly = auth()->user()->isUnitReadOnly(); @endphp

<x-app-layout>
    <x-slot name="header">Ruang</x-slot>

    @if (session('status'))
        <div role="status" class="mb-4 rounded-xl bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('status') }}</div>
    @endif

    @if (session('error'))
        <div role="alert" class="mb-4 rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700">{{ session('error') }}</div>
    @endif

    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-slate-500">Unit: <span class="font-medium text-slate-700">{{ $unit?->nama ?? '-' }}</span></p>

        @unless ($readOnly)
            <a href="{{ route('ruang.create') }}"
               class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                <x-heroicon-o-plus class="h-4 w-4" /> Tambah ruang
            </a>
        @endunless
    </div>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-left text-slate-500">
                    <tr>
                        <th class="px-5 py-3 font-medium">Nama / kode</th>
                        <th class="px-5 py-3 font-medium">Gedung</th>
                        <th class="px-5 py-3 font-medium">Kapasitas</th>
                        <th class="px-5 py-3 font-medium">Status</th>
                        @unless ($readOnly)
                            <th class="px-5 py-3 text-right font-medium">Aksi</th>
                        @endunless
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($items as $r)
                        <tr class="{{ $r->is_active ? '' : 'bg-slate-50 text-slate-400' }}">
                            <td class="px-5 py-3 font-medium {{ $r->is_active ? 'text-slate-900' : '' }}">{{ $r->nama_kode }}</td>
                            <td class="px-5 py-3">{{ $r->gedung ?: '-' }}</td>
                            <td class="px-5 py-3">{{ $r->kapasitas ?: '-' }}</td>
                            <td class="px-5 py-3">
                                @if ($r->is_active)
                                    <span class="rounded-full bg-green-100 px-2.5 py-1 text-xs font-medium text-green-700">Aktif</span>
                                @else
                                    <span class="rounded-full bg-slate-200 px-2.5 py-1 text-xs font-medium text-slate-600">Nonaktif</span>
                                @endif
                            </td>
                            @unless ($readOnly)
                                <td class="whitespace-nowrap px-5 py-3 text-right">
                                    <a href="{{ route('ruang.edit', $r) }}" class="font-medium text-indigo-600 hover:text-indigo-800">Ubah</a>

                                    <form method="POST" action="{{ route('ruang.status', $r) }}" class="ml-3 inline"
                                          onsubmit="return confirm(@js(($r->is_active ? 'Nonaktifkan' : 'Aktifkan') . ' ruang ' . $r->nama_kode . '?'))">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="font-medium {{ $r->is_active ? 'text-amber-600 hover:text-amber-800' : 'text-green-600 hover:text-green-800' }}">
                                            {{ $r->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>

                                    <form method="POST" action="{{ route('ruang.destroy', $r) }}" class="ml-3 inline"
                                          onsubmit="const v = prompt(@js('HAPUS PERMANEN ruang ' . $r->nama_kode . '. Tindakan ini tidak bisa dibatalkan. Ketik nama/kode ruang persis seperti tertulis untuk melanjutkan:')); if (v === null) { return false; } this.konfirmasi.value = v;">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="konfirmasi" value="">
                                        <button type="submit" class="font-medium text-red-600 hover:text-red-800">Hapus</button>
                                    </form>
                                </td>
                            @endunless
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $readOnly ? 4 : 5 }}" class="px-5 py-10 text-center text-slate-500">
                                @if ($readOnly)
                                    Belum ada ruang di unit ini.
                                @else
                                    Belum ada ruang. Klik "Tambah ruang" untuk membuat yang pertama.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>