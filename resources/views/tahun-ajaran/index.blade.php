@php
    $readOnly = auth()->user()->isUnitReadOnly();
    $aktif = $items->firstWhere('is_active', true);
@endphp

<x-app-layout>
    <x-slot name="header">Tahun Ajaran</x-slot>

    @if (session('status'))
        <div role="status" class="mb-4 rounded-xl bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('status') }}</div>
    @endif

    @if (session('error'))
        <div role="alert" class="mb-4 rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700">{{ session('error') }}</div>
    @endif

    @unless ($aktif)
        <div class="mb-4 flex items-start gap-3 rounded-xl border border-amber-300 bg-amber-50 px-4 py-3 text-sm text-amber-800">
            <x-heroicon-o-exclamation-triangle class="mt-0.5 h-5 w-5 flex-none" />
            <p>Unit ini belum memiliki tahun ajaran aktif. Jadwal hanya bisa dibuat untuk tahun ajaran yang sedang aktif.</p>
        </div>
    @endunless

    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-slate-500">Unit: <span class="font-medium text-slate-700">{{ $unit?->nama ?? '-' }}</span></p>

        @unless ($readOnly)
            <a href="{{ route('tahun-ajaran.create') }}"
               class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                <x-heroicon-o-plus class="h-4 w-4" /> Tambah tahun ajaran
            </a>
        @endunless
    </div>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-left text-slate-500">
                    <tr>
                        <th class="px-5 py-3 font-medium">Nama</th>
                        <th class="px-5 py-3 font-medium">Mulai</th>
                        <th class="px-5 py-3 font-medium">Selesai</th>
                        <th class="px-5 py-3 font-medium">Status</th>
                        @unless ($readOnly)
                            <th class="px-5 py-3 text-right font-medium">Aksi</th>
                        @endunless
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($items as $t)
                        <tr class="{{ $t->is_active ? '' : 'text-slate-500' }}">
                            <td class="px-5 py-3 font-medium {{ $t->is_active ? 'text-slate-900' : '' }}">{{ $t->nama }}</td>
                            <td class="whitespace-nowrap px-5 py-3">{{ $t->tanggal_mulai->translatedFormat('d M Y') }}</td>
                            <td class="whitespace-nowrap px-5 py-3">{{ $t->tanggal_selesai->translatedFormat('d M Y') }}</td>
                            <td class="px-5 py-3">
                                @if ($t->is_active)
                                    <span class="rounded-full bg-green-100 px-2.5 py-1 text-xs font-medium text-green-700">Aktif</span>
                                @else
                                    <span class="rounded-full bg-slate-200 px-2.5 py-1 text-xs font-medium text-slate-600">Arsip</span>
                                @endif
                            </td>
                            @unless ($readOnly)
                                <td class="whitespace-nowrap px-5 py-3 text-right">
                                    <a href="{{ route('tahun-ajaran.edit', $t) }}" class="font-medium text-indigo-600 hover:text-indigo-800">Ubah</a>

                                    @php
                                        $konfirmasi = $t->is_active
                                            ? 'Arsipkan ' . $t->nama . '? Unit belum punya tahun ajaran aktif sampai Anda mengaktifkan yang lain.'
                                            : 'Aktifkan ' . $t->nama . '?' . ($aktif ? ' Tahun ajaran aktif saat ini (' . $aktif->nama . ') akan diarsipkan.' : '');
                                    @endphp
                                    <form method="POST" action="{{ route('tahun-ajaran.status', $t) }}" class="ml-3 inline"
                                          onsubmit="return confirm(@js($konfirmasi))">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="font-medium {{ $t->is_active ? 'text-amber-600 hover:text-amber-800' : 'text-green-600 hover:text-green-800' }}">
                                            {{ $t->is_active ? 'Arsipkan' : 'Aktifkan' }}
                                        </button>
                                    </form>

                                    <form method="POST" action="{{ route('tahun-ajaran.destroy', $t) }}" class="ml-3 inline"
                                          onsubmit="const v = prompt(@js('HAPUS PERMANEN ' . $t->nama . '. Tindakan ini tidak bisa dibatalkan. Ketik nama tahun ajaran persis seperti tertulis untuk melanjutkan:')); if (v === null) { return false; } this.konfirmasi.value = v;">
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
                                    Belum ada tahun ajaran di unit ini.
                                @else
                                    Belum ada tahun ajaran. Klik "Tambah tahun ajaran" untuk membuat yang pertama.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>