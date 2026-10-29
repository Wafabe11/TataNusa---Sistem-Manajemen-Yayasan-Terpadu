@php $readOnly = auth()->user()->isUnitReadOnly(); @endphp

<x-app-layout>
    <x-slot name="header">Kelas</x-slot>

    @if (session('status'))
        <div role="status" class="mb-4 rounded-xl bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('status') }}</div>
    @endif

    @if (session('error'))
        <div role="alert" class="mb-4 rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700">{{ session('error') }}</div>
    @endif

    @if ($errors->any())
        <div role="alert" class="mb-4 rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</div>
    @endif

    @if ($tahunAjarans->isEmpty())
        <div class="rounded-xl border border-amber-300 bg-amber-50 p-5 text-sm text-amber-800">
            Belum ada tahun ajaran di unit ini. Kelas selalu terikat pada satu tahun ajaran, jadi buat dulu di menu
            <a href="{{ route('tahun-ajaran.index') }}" class="font-semibold underline">Tahun Ajaran</a>.
        </div>
    @else
        <p class="mb-4 text-sm text-slate-500">Unit: <span class="font-medium text-slate-700">{{ $unit?->nama ?? '-' }}</span></p>

        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <form method="GET" action="{{ route('kelas.index') }}">
                <select name="ta" onchange="this.form.submit()"
                        class="rounded-lg border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @foreach ($tahunAjarans as $t)
                        <option value="{{ $t->id }}" @selected($dipilih->id === $t->id)>
                            {{ $t->nama }}{{ $t->is_active ? ' (aktif)' : ' (arsip)' }}
                        </option>
                    @endforeach
                </select>
            </form>

            @unless ($readOnly)
                <a href="{{ route('kelas.create', ['ta' => $dipilih->id]) }}"
                   class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                    <x-heroicon-o-plus class="h-4 w-4" /> Tambah kelas
                </a>
            @endunless
        </div>

        @unless ($readOnly)
            @php
                $sumberList = $tahunAjarans->where('id', '!=', $dipilih->id)
                    ->filter(fn ($t) => ($jumlahKelas[$t->id] ?? 0) > 0);
                $kelasTujuan = $jumlahKelas[$dipilih->id] ?? 0;
            @endphp

            @if ($sumberList->isNotEmpty())
                <details class="mb-4 rounded-xl border border-slate-200 bg-white shadow-sm" @if ($kelasTujuan === 0) open @endif>
                    <summary class="cursor-pointer px-5 py-3 text-sm font-semibold text-slate-900">
                        Salin kelas dari tahun ajaran lain ke {{ $dipilih->nama }}
                    </summary>

                    <form method="POST" action="{{ route('kelas.salin') }}" class="border-t border-slate-100 p-5"
                          onsubmit="return confirm('Salin kelas aktif beserta anggota saat ini dari ' + this.sumber.selectedOptions[0].text + ' ke ' + @js($dipilih->nama) + '?')">
                        @csrf
                        <input type="hidden" name="target" value="{{ $dipilih->id }}">

                        <label for="sumber" class="block text-sm font-medium text-slate-700">Salin dari</label>
                        <select id="sumber" name="sumber" required
                                class="mt-1.5 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:w-96">
                            @foreach ($sumberList as $t)
                                <option value="{{ $t->id }}">
                                    {{ $t->nama }}{{ $t->is_active ? ' (aktif)' : ' (arsip)' }} - {{ $jumlahKelas[$t->id] }} kelas aktif
                                </option>
                            @endforeach
                        </select>

                        @if ($kelasTujuan > 0)
                            <p class="mt-3 rounded-lg bg-amber-50 px-3 py-2 text-xs text-amber-800">
                                {{ $dipilih->nama }} sudah memiliki {{ $kelasTujuan }} kelas aktif. Kelas yang namanya sama akan dilewati, bukan ditimpa.
                            </p>
                        @endif

                        <ul class="mt-3 list-inside list-disc space-y-1 text-xs text-slate-500">
                            <li>Yang disalin: kelas aktif (nama, tingkat, wali kelas jika masih guru aktif) dan anggota yang saat ini masih tercatat.</li>
                            <li>Tanggal mulai anggota di kelas baru adalah awal tahun ajaran {{ $dipilih->nama }}.</li>
                            <li>Siswa nonaktif, kelas nonaktif, dan riwayat anggota tidak ikut. Nonaktifkan siswa yang sudah lulus sebelum menyalin.</li>
                            <li>Data di tahun ajaran sumber tidak diubah. Setelah menyalin, sesuaikan nama dan tingkat kelas untuk kenaikan kelas.</li>
                        </ul>

                        <button type="submit" class="mt-4 rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">
                            Salin ke {{ $dipilih->nama }}
                        </button>
                    </form>
                </details>
            @endif
        @endunless

        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50 text-left text-slate-500">
                        <tr>
                            <th class="px-5 py-3 font-medium">Nama kelas</th>
                            <th class="px-5 py-3 font-medium">Tingkat</th>
                            <th class="px-5 py-3 font-medium">Wali kelas</th>
                            <th class="px-5 py-3 font-medium">Siswa</th>
                            <th class="px-5 py-3 font-medium">Status</th>
                            @unless ($readOnly)
                                <th class="px-5 py-3 text-right font-medium">Aksi</th>
                            @endunless
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($items as $k)
                            <tr class="{{ $k->is_active ? '' : 'bg-slate-50 text-slate-400' }}">
                                <td class="px-5 py-3 font-medium {{ $k->is_active ? 'text-slate-900' : '' }}">{{ $k->nama }}</td>
                                <td class="px-5 py-3">{{ $k->tingkat }}</td>
                                <td class="px-5 py-3">{{ $k->waliKelas?->nama_lengkap ?? '-' }}</td>
                                <td class="px-5 py-3">
                                    <a href="{{ route('kelas.anggota', $k) }}" class="font-medium text-indigo-600 hover:text-indigo-800">
                                        {{ $k->siswa_count }} siswa
                                    </a>
                                </td>
                                <td class="px-5 py-3">
                                    @if ($k->is_active)
                                        <span class="rounded-full bg-green-100 px-2.5 py-1 text-xs font-medium text-green-700">Aktif</span>
                                    @else
                                        <span class="rounded-full bg-slate-200 px-2.5 py-1 text-xs font-medium text-slate-600">Nonaktif</span>
                                    @endif
                                </td>
                                @unless ($readOnly)
                                    <td class="whitespace-nowrap px-5 py-3 text-right">
                                        <a href="{{ route('kelas.edit', $k) }}" class="font-medium text-indigo-600 hover:text-indigo-800">Ubah</a>

                                        <form method="POST" action="{{ route('kelas.status', $k) }}" class="ml-3 inline"
                                              onsubmit="return confirm(@js(($k->is_active ? 'Nonaktifkan' : 'Aktifkan') . ' kelas ' . $k->nama . '?'))">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="font-medium {{ $k->is_active ? 'text-amber-600 hover:text-amber-800' : 'text-green-600 hover:text-green-800' }}">
                                                {{ $k->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>

                                        <form method="POST" action="{{ route('kelas.destroy', $k) }}" class="ml-3 inline"
                                              onsubmit="const v = prompt(@js('HAPUS PERMANEN kelas ' . $k->nama . '. Tindakan ini tidak bisa dibatalkan. Ketik nama kelas persis seperti tertulis untuk melanjutkan:')); if (v === null) { return false; } this.konfirmasi.value = v;">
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
                                <td colspan="{{ $readOnly ? 5 : 6 }}" class="px-5 py-10 text-center text-slate-500">
                                    @if ($readOnly)
                                        Belum ada kelas di tahun ajaran ini.
                                    @else
                                        Belum ada kelas di tahun ajaran ini. Klik "Tambah kelas" untuk membuat yang pertama, atau salin dari tahun ajaran lain.
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</x-app-layout>