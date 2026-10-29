@php $readOnly = auth()->user()->isUnitReadOnly(); @endphp

<x-app-layout>
    <x-slot name="header">Penugasan Mengajar</x-slot>

    @if (session('status'))
        <div role="status" class="mb-4 rounded-xl bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('status') }}
        </div>
    @endif

    @if (session('error'))
        <div role="alert" class="mb-4 rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700">{{ session('error') }}</div>
    @endif

    @if ($tahunAjarans->isEmpty())
        <div class="rounded-xl border border-amber-300 bg-amber-50 p-5 text-sm text-amber-800">
            Belum ada tahun ajaran di unit ini. Penugasan selalu terikat pada satu tahun ajaran, jadi buat dulu di menu
            <a href="{{ route('tahun-ajaran.index') }}" class="font-semibold underline">Tahun Ajaran</a>.
        </div>
    @else
        <p class="mb-4 text-sm text-slate-500">
            Unit: <span class="font-medium text-slate-700">{{ $unit?->nama ?? '-' }}</span>
            &middot; {{ $items->total() }} penugasan
        </p>

        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <form method="GET" action="{{ route('penugasan-mengajar.index') }}" class="flex flex-wrap gap-2">
                <select name="ta" onchange="this.form.submit()"
                    class="rounded-lg border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @foreach ($tahunAjarans as $t)
                        <option value="{{ $t->id }}" @selected($dipilih->id === $t->id)>
                            {{ $t->nama }}{{ $t->is_active ? ' (aktif)' : ' (arsip)' }}
                        </option>
                    @endforeach
                </select>
                <input type="search" name="q" value="{{ request('q') }}"
                    placeholder="Cari guru, mata pelajaran, atau kelas"
                    class="w-72 rounded-lg border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                <button type="submit"
                    class="rounded-lg border border-slate-300 px-3 text-sm font-medium text-slate-700 hover:bg-slate-50">Cari</button>
            </form>

            @unless ($readOnly)
                <a href="{{ route('penugasan-mengajar.create', ['ta' => $dipilih->id]) }}"
                    class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                    <x-heroicon-o-plus class="h-4 w-4" /> Tambah penugasan
                </a>
            @endunless
        </div>

        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50 text-left text-slate-500">
                        <tr>
                            <th class="px-5 py-3 font-medium">Guru / Dosen</th>
                            <th class="px-5 py-3 font-medium">Mata pelajaran</th>
                            <th class="px-5 py-3 font-medium">Kelas</th>
                            <th class="px-5 py-3 font-medium">Beban</th>
                            <th class="px-5 py-3 font-medium">Status</th>
                            @unless ($readOnly)
                                <th class="px-5 py-3 text-right font-medium">Aksi</th>
                            @endunless
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($items as $p)
                            @php $m = $p->mataPelajaran; @endphp
                            <tr class="{{ $p->is_active ? '' : 'bg-slate-50 text-slate-400' }}">
                                <td class="px-5 py-3 font-medium {{ $p->is_active ? 'text-slate-900' : '' }}">
                                    {{ $p->guru->nama_lengkap }}</td>
                                <td class="px-5 py-3">
                                    {{ $m->nama }}
                                    <span class="ml-1 font-mono text-xs text-slate-400">{{ $m->kode }}</span>
                                </td>
                                <td class="px-5 py-3">{{ $p->kelas->nama }}</td>
                                <td class="px-5 py-3">
                                    @if ($m->sks)
                                        {{ $m->sks }} SKS
                                    @elseif ($m->jam_per_minggu)
                                        {{ $m->jam_per_minggu }} jam/minggu
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="px-5 py-3">
                                    @if ($p->is_active)
                                        <span
                                            class="rounded-full bg-green-100 px-2.5 py-1 text-xs font-medium text-green-700">Aktif</span>
                                    @else
                                        <span
                                            class="rounded-full bg-slate-200 px-2.5 py-1 text-xs font-medium text-slate-600">Nonaktif</span>
                                    @endif
                                </td>
                                @unless ($readOnly)
                                    <td class="whitespace-nowrap px-5 py-3 text-right">
                                        <form method="POST" action="{{ route('penugasan-mengajar.status', $p) }}"
                                            class="inline" onsubmit="return confirm(@js(($p->is_active ? 'Nonaktifkan' : 'Aktifkan') . ' penugasan ' . $p->guru->nama_lengkap . ' - ' . $m->nama . ' - ' . $p->kelas->nama . '?'))">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                class="font-medium {{ $p->is_active ? 'text-amber-600 hover:text-amber-800' : 'text-green-600 hover:text-green-800' }}">
                                                {{ $p->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>

                                        <form method="POST" action="{{ route('penugasan-mengajar.destroy', $p) }}"
                                            class="ml-3 inline" onsubmit="return confirm(@js('HAPUS penugasan ' . $p->guru->nama_lengkap . ' - ' . $m->nama . ' - ' . $p->kelas->nama . '? Penugasan yang sudah dipakai data lain tidak bisa dihapus.'))">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="font-medium text-red-600 hover:text-red-800">Hapus</button>
                                        </form>
                                    </td>
                                @endunless
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $readOnly ? 5 : 6 }}" class="px-5 py-10 text-center text-slate-500">
                                    @if (request('q'))
                                        Tidak ada penugasan yang cocok dengan pencarian.
                                    @elseif ($readOnly)
                                        Belum ada penugasan di tahun ajaran ini.
                                    @else
                                        Belum ada penugasan di tahun ajaran ini. Klik "Tambah penugasan" untuk membuat
                                        yang pertama.
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-4">{{ $items->links() }}</div>
    @endif
</x-app-layout>
