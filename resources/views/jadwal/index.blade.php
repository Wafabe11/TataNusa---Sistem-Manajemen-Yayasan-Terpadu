@php
    $readOnly = auth()->user()->isUnitReadOnly();
    $jam = fn($t) => substr($t, 0, 5);
@endphp

<x-app-layout>
    <x-slot name="header">Jadwal</x-slot>
    @include('jadwal._tab', ['aktif' => 'daftar'])

    @if (session('status'))
        <div role="status" class="mb-4 rounded-xl bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('status') }}
        </div>
    @endif

    @if (session('error'))
        <div role="alert" class="mb-4 rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700">{{ session('error') }}</div>
    @endif

    @if ($tahunAjarans->isEmpty())
        <div class="rounded-xl border border-amber-300 bg-amber-50 p-5 text-sm text-amber-800">
            Belum ada tahun ajaran di unit ini. Jadwal selalu terikat pada satu tahun ajaran, jadi buat dulu di menu
            <a href="{{ route('tahun-ajaran.index') }}" class="font-semibold underline">Tahun Ajaran</a>.
        </div>
    @else
        @php $bolehUbah = ! $readOnly && $dipilih->is_active; @endphp

        @unless ($dipilih->is_active)
            <div
                class="mb-4 flex items-start gap-3 rounded-xl border border-amber-300 bg-amber-50 px-4 py-3 text-sm text-amber-800">
                <x-heroicon-o-exclamation-triangle class="mt-0.5 h-5 w-5 flex-none" />
                <p>
                    Tahun ajaran {{ $dipilih->nama }} berstatus arsip, jadi jadwalnya hanya bisa dilihat.
                    Jadwal baru hanya bisa dibuat untuk tahun ajaran aktif
                    (<a href="{{ route('tahun-ajaran.index') }}" class="font-semibold underline">atur di menu Tahun
                        Ajaran</a>).
                </p>
            </div>
        @endunless

        <p class="mb-4 text-sm text-slate-500">
            Unit: <span class="font-medium text-slate-700">{{ $unit?->nama ?? '-' }}</span>
            &middot; {{ $items->total() }} slot
        </p>

        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <form method="GET" action="{{ route('jadwal.index') }}" class="flex flex-wrap gap-2">
                <select name="ta" onchange="this.form.kelas.value=''; this.form.guru.value=''; this.form.submit()"
                    class="rounded-lg border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @foreach ($tahunAjarans as $t)
                        <option value="{{ $t->id }}" @selected($dipilih->id === $t->id)>
                            {{ $t->nama }}{{ $t->is_active ? ' (aktif)' : ' (arsip)' }}</option>
                    @endforeach
                </select>

                <select name="hari" onchange="this.form.submit()"
                    class="rounded-lg border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">Semua hari</option>
                    @foreach ($hariList as $h)
                        <option value="{{ $h->value }}" @selected(request('hari') === $h->value)>{{ $h->label() }}</option>
                    @endforeach
                </select>

                <select name="kelas" onchange="this.form.submit()"
                    class="rounded-lg border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">Semua kelas</option>
                    @foreach ($kelasList as $k)
                        <option value="{{ $k->id }}" @selected((int) request('kelas') === $k->id)>{{ $k->nama }}</option>
                    @endforeach
                </select>

                <select name="guru" onchange="this.form.submit()"
                    class="rounded-lg border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">Semua guru</option>
                    @foreach ($guruList as $g)
                        <option value="{{ $g->id }}" @selected((int) request('guru') === $g->id)>{{ $g->nama_lengkap }}
                        </option>
                    @endforeach
                </select>
            </form>

            @if ($bolehUbah)
                <a href="{{ route('jadwal.create') }}"
                    class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                    <x-heroicon-o-plus class="h-4 w-4" /> Tambah jadwal
                </a>
            @endif
        </div>

        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50 text-left text-slate-500">
                        <tr>
                            <th class="px-5 py-3 font-medium">Jam</th>
                            <th class="px-5 py-3 font-medium">Kelas</th>
                            <th class="px-5 py-3 font-medium">Mata pelajaran</th>
                            <th class="px-5 py-3 font-medium">Guru</th>
                            <th class="px-5 py-3 font-medium">Ruang</th>
                            @if ($bolehUbah)
                                <th class="px-5 py-3 text-right font-medium">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @php $hariSebelum = null; @endphp
                        @forelse ($items as $j)
                            @if ($hariSebelum !== $j->hari->value)
                                @php $hariSebelum = $j->hari->value; @endphp
                                <tr class="bg-slate-100">
                                    <td colspan="{{ $bolehUbah ? 6 : 5 }}"
                                        class="px-5 py-2 text-xs font-semibold uppercase tracking-wider text-slate-600">
                                        {{ $j->hari->label() }}</td>
                                </tr>
                            @endif
                            <tr>
                                <td class="whitespace-nowrap px-5 py-3 font-medium text-slate-900">
                                    {{ $jam($j->jam_mulai) }} - {{ $jam($j->jam_selesai) }}</td>
                                <td class="px-5 py-3">{{ $j->kelas_nama }}</td>
                                <td class="px-5 py-3">
                                    {{ $j->mapel_nama }}
                                    <span class="ml-1 font-mono text-xs text-slate-400">{{ $j->mapel_kode }}</span>
                                </td>
                                <td class="px-5 py-3">{{ $j->guru_nama }}</td>
                                <td class="px-5 py-3">{{ $j->ruang_nama }}</td>
                                @if ($bolehUbah)
                                    <td class="whitespace-nowrap px-5 py-3 text-right">
                                        <a href="{{ route('jadwal.edit', $j) }}"
                                            class="font-medium text-indigo-600 hover:text-indigo-800">Ubah</a>

                                        <form method="POST" action="{{ route('jadwal.destroy', $j) }}"
                                            class="ml-3 inline" onsubmit="return confirm(@js('Hapus jadwal ' . $j->hari->label() . ' ' . $jam($j->jam_mulai) . '-' . $jam($j->jam_selesai) . ' kelas ' . $j->kelas_nama . '? Datanya tetap tersimpan sebagai riwayat.'))">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="font-medium text-red-600 hover:text-red-800">Hapus</button>
                                        </form>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $bolehUbah ? 6 : 5 }}" class="px-5 py-10 text-center text-slate-500">
                                    @if (request('hari') || request('kelas') || request('guru'))
                                        Tidak ada jadwal yang cocok dengan filter.
                                    @elseif ($bolehUbah)
                                        Belum ada jadwal di tahun ajaran ini. Klik "Tambah jadwal" untuk membuat yang
                                        pertama.
                                    @else
                                        Belum ada jadwal di tahun ajaran ini.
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
