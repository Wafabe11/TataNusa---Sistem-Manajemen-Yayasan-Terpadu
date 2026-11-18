@php
    $readOnly = auth()->user()->isUnitReadOnly();
    $bolehUbah = $dipilih && !$readOnly && $dipilih->is_active;
    $jam = fn($t) => substr($t, 0, 5);
    $kolom = $bolehUbah ? 6 : 5;
@endphp

<x-app-layout>
    <x-slot name="header">Daftar Jadwal</x-slot>

    <x-slot name="actions">
        @if ($bolehUbah)
            <x-btn :href="route('jadwal.create')">
                <x-heroicon-o-plus class="h-4 w-4" /> Tambah jadwal
            </x-btn>
        @endif
    </x-slot>

    @include('jadwal._tab', ['aktif' => 'daftar'])

    <x-flash />

    @if ($tahunAjarans->isEmpty())
        <x-alert>
            Belum ada tahun ajaran di unit ini. Jadwal selalu terikat pada satu tahun ajaran, jadi buat dulu di menu
            <a href="{{ route('tahun-ajaran.index') }}" class="font-semibold underline">Tahun Ajaran</a>.
        </x-alert>
    @else
        @unless ($dipilih->is_active)
            <x-alert class="mb-4">
                Tahun ajaran {{ $dipilih->nama }} berstatus arsip, jadi jadwalnya hanya bisa dilihat. Jadwal baru hanya bisa
                dibuat untuk tahun ajaran aktif
                (<a href="{{ route('tahun-ajaran.index') }}" class="font-semibold underline">atur di menu Tahun Ajaran</a>).
            </x-alert>
        @endunless

        <p class="mb-4 text-sm text-ink-soft">
            Unit: <span class="font-medium text-ink">{{ $unit?->nama ?? '-' }}</span> &middot; {{ $items->total() }} slot
        </p>

        <form method="GET" action="{{ route('jadwal.index') }}" class="mb-4 grid gap-2 sm:grid-cols-2 lg:grid-cols-5">
            <div>
                <label for="ta" class="sr-only">Tahun ajaran</label>
                <x-select name="ta" onchange="this.form.kelas.value=''; this.form.guru.value=''">
                    @foreach ($tahunAjarans as $t)
                        <option value="{{ $t->id }}" @selected($dipilih->id === $t->id)>
                            {{ $t->nama }}{{ $t->is_active ? ' (aktif)' : ' (arsip)' }}</option>
                    @endforeach
                </x-select>
            </div>

            <div>
                <label for="hari" class="sr-only">Hari</label>
                <x-select name="hari">
                    <option value="">Semua hari</option>
                    @foreach ($hariList as $h)
                        <option value="{{ $h->value }}" @selected(request('hari') === $h->value)>{{ $h->label() }}</option>
                    @endforeach
                </x-select>
            </div>

            <div>
                <label for="kelas" class="sr-only">Kelas</label>
                <x-select name="kelas">
                    <option value="">Semua kelas</option>
                    @foreach ($kelasList as $k)
                        <option value="{{ $k->id }}" @selected((int) request('kelas') === $k->id)>{{ $k->nama }}</option>
                    @endforeach
                </x-select>
            </div>

            <div>
                <label for="guru" class="sr-only">Guru</label>
                <x-select name="guru">
                    <option value="">Semua guru</option>
                    @foreach ($guruList as $g)
                        <option value="{{ $g->id }}" @selected((int) request('guru') === $g->id)>{{ $g->nama_lengkap }}
                        </option>
                    @endforeach
                </x-select>
            </div>

            <x-btn type="submit" variant="secondary">Terapkan</x-btn>
        </form>

        <x-data-table caption="Daftar jadwal mingguan">
            <x-slot name="head">
                <x-th>Jam</x-th>
                <x-th>Kelas</x-th>
                <x-th>Mata pelajaran</x-th>
                <x-th>Guru</x-th>
                <x-th>Ruang</x-th>
                @if ($bolehUbah)
                    <x-th right>Aksi</x-th>
                @endif
            </x-slot>

            @php $hariSebelum = null; @endphp
            @forelse ($items as $j)
                @if ($hariSebelum !== $j->hari->value)
                    @php $hariSebelum = $j->hari->value; @endphp
                    <tr class="bg-canvas">
                        <td colspan="{{ $kolom }}" class="px-5 py-2 text-sm font-semibold text-ink">
                            {{ $j->hari->label() }}</td>
                    </tr>
                @endif

                <tr>
                    <x-td class="whitespace-nowrap font-medium text-ink">{{ $jam($j->jam_mulai) }} -
                        {{ $jam($j->jam_selesai) }}</x-td>
                    <x-td>{{ $j->kelas_nama }}</x-td>
                    <x-td>
                        {{ $j->mapel_nama }}
                        <span class="ml-1 font-mono text-xs text-ink-soft">{{ $j->mapel_kode }}</span>
                    </x-td>
                    <x-td>{{ $j->guru_nama }}</x-td>
                    <x-td>{{ $j->ruang_nama }}</x-td>
                    @if ($bolehUbah)
                        <x-td class="whitespace-nowrap">
                            <div class="flex flex-wrap items-center justify-end gap-1">
                                <x-btn :href="route('jadwal.edit', $j)" variant="ghost" size="sm">Ubah</x-btn>

                                <x-action-form method="DELETE" :action="route('jadwal.destroy', $j)" confirm-title="Hapus jadwal?"
                                    :confirm-message="'Jadwal ' .
                                        $j->hari->label() .
                                        ' ' .
                                        $jam($j->jam_mulai) .
                                        '-' .
                                        $jam($j->jam_selesai) .
                                        ' kelas ' .
                                        $j->kelas_nama .
                                        ' dihapus dari daftar. Datanya tetap tersimpan sebagai riwayat.'" confirm-label="Hapus jadwal" :danger="true">
                                    <x-btn type="submit" size="sm" variant="ghost-danger">Hapus</x-btn>
                                </x-action-form>
                            </div>
                        </x-td>
                    @endif
                </tr>
            @empty
                <x-empty-row :cols="$kolom">
                    @if (request('hari') || request('kelas') || request('guru'))
                        Tidak ada jadwal yang cocok dengan filter.
                    @elseif ($bolehUbah)
                        Belum ada jadwal di tahun ajaran ini. Klik "Tambah jadwal" untuk membuat yang pertama.
                    @else
                        Belum ada jadwal di tahun ajaran ini.
                    @endif
                </x-empty-row>
            @endforelse
        </x-data-table>

        <div class="mt-4">{{ $items->links() }}</div>
    @endif
</x-app-layout>
