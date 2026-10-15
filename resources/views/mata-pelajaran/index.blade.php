@php $readOnly = auth()->user()->isUnitReadOnly(); @endphp

<x-app-layout>
    <x-slot name="header">{{ $universitas ? 'Mata Kuliah' : 'Mata Pelajaran' }}</x-slot>

    @if (session('status'))
        <div role="status" class="mb-4 rounded-xl bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('status') }}</div>
    @endif

    @if (session('error'))
        <div role="alert" class="mb-4 rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700">{{ session('error') }}</div>
    @endif

    <p class="mb-4 text-sm text-slate-500">Unit: <span class="font-medium text-slate-700">{{ $unit?->nama ?? '-' }}</span></p>

    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <form method="GET" action="{{ route('mata-pelajaran.index') }}" class="flex gap-2">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari kode atau nama"
                   class="w-64 rounded-lg border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            <button type="submit" class="rounded-lg border border-slate-300 px-3 text-sm font-medium text-slate-700 hover:bg-slate-50">Cari</button>
        </form>

        @unless ($readOnly)
            <a href="{{ route('mata-pelajaran.create') }}"
               class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                <x-heroicon-o-plus class="h-4 w-4" /> Tambah
            </a>
        @endunless
    </div>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-left text-slate-500">
                    <tr>
                        <th class="px-5 py-3 font-medium">Kode</th>
                        <th class="px-5 py-3 font-medium">Nama</th>
                        <th class="px-5 py-3 font-medium">{{ $universitas ? 'SKS' : 'Jam/minggu' }}</th>
                        <th class="px-5 py-3 font-medium">Status</th>
                        @unless ($readOnly)
                            <th class="px-5 py-3 text-right font-medium">Aksi</th>
                        @endunless
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($items as $m)
                        <tr class="{{ $m->is_active ? '' : 'bg-slate-50 text-slate-400' }}">
                            <td class="px-5 py-3 font-mono">{{ $m->kode }}</td>
                            <td class="px-5 py-3 font-medium {{ $m->is_active ? 'text-slate-900' : '' }}">{{ $m->nama }}</td>
                            <td class="px-5 py-3">{{ ($universitas ? $m->sks : $m->jam_per_minggu) ?? '-' }}</td>
                            <td class="px-5 py-3">
                                @if ($m->is_active)
                                    <span class="rounded-full bg-green-100 px-2.5 py-1 text-xs font-medium text-green-700">Aktif</span>
                                @else
                                    <span class="rounded-full bg-slate-200 px-2.5 py-1 text-xs font-medium text-slate-600">Nonaktif</span>
                                @endif
                            </td>
                            @unless ($readOnly)
                                <td class="whitespace-nowrap px-5 py-3 text-right">
                                    <a href="{{ route('mata-pelajaran.edit', $m) }}" class="font-medium text-indigo-600 hover:text-indigo-800">Ubah</a>

                                    <form method="POST" action="{{ route('mata-pelajaran.status', $m) }}" class="ml-3 inline"
                                          onsubmit="return confirm(@js(($m->is_active ? 'Nonaktifkan' : 'Aktifkan') . ' ' . $m->nama . '?'))">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="font-medium {{ $m->is_active ? 'text-amber-600 hover:text-amber-800' : 'text-green-600 hover:text-green-800' }}">
                                            {{ $m->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>

                                    <form method="POST" action="{{ route('mata-pelajaran.destroy', $m) }}" class="ml-3 inline"
                                          onsubmit="const v = prompt(@js('HAPUS PERMANEN ' . $m->nama . '. Tindakan ini tidak bisa dibatalkan. Ketik kode (' . $m->kode . ') untuk melanjutkan:')); if (v === null) { return false; } this.konfirmasi.value = v;">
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
                                @if (request('q'))
                                    Tidak ada data yang cocok dengan pencarian.
                                @elseif ($readOnly)
                                    Belum ada data di unit ini.
                                @else
                                    Belum ada data. Klik "Tambah" untuk membuat yang pertama.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>