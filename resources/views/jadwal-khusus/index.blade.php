@php
    $readOnly = auth()->user()->isUnitReadOnly();
    $hariIni = \Carbon\Carbon::today();
    $jam = fn($t) => substr($t, 0, 5);
    $kolom = $readOnly ? 7 : 8;
@endphp

<x-app-layout>
    <x-slot name="header">Jadwal Khusus</x-slot>

    <x-slot name="actions">
        @if ($ta && !$readOnly)
            <x-btn :href="route('jadwal-khusus.create')">
                <x-heroicon-o-plus class="h-4 w-4" /> Tambah jadwal khusus
            </x-btn>
        @endif
    </x-slot>

    @include('jadwal._tab', ['aktif' => 'khusus'])

    <x-flash />

    @unless ($ta)
        <x-alert>
            Unit ini belum memiliki tahun ajaran aktif. Jadwal khusus hanya bisa dibuat untuk tahun ajaran yang sedang
            aktif.
            Aktifkan di menu <a href="{{ route('tahun-ajaran.index') }}" class="font-semibold underline">Tahun Ajaran</a>.
        </x-alert>
    @else
        <p class="mb-4 text-sm text-ink-soft">
            Unit: <span class="font-medium text-ink">{{ $unit?->nama ?? '-' }}</span>
            &middot; {{ $items->total() }} jadwal khusus pada rentang ini
        </p>

        <form method="GET" action="{{ route('jadwal-khusus.index') }}" class="mb-4 grid gap-2 sm:grid-cols-2 lg:grid-cols-6">
            <div>
                <label for="dari" class="sr-only">Dari tanggal</label>
                <x-input name="dari" type="date" :value="$dari->toDateString()" />
            </div>
            <div>
                <label for="sampai" class="sr-only">Sampai tanggal</label>
                <x-input name="sampai" type="date" :value="$sampai->toDateString()" />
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
                        <option value="{{ $g->id }}" @selected((int) request('guru') === $g->id)>{{ $g->nama_lengkap }}</option>
                    @endforeach
                </x-select>
            </div>
            <x-btn type="submit" variant="secondary">Terapkan</x-btn>
        </form>

        <x-data-table caption="Daftar jadwal khusus">
            <x-slot name="head">
                <x-th>Tanggal</x-th>
                <x-th>Jam</x-th>
                <x-th>Kelas</x-th>
                <x-th>Mata pelajaran</x-th>
                <x-th>Guru</x-th>
                <x-th>Ruang</x-th>
                <x-th>Jenis</x-th>
                @unless ($readOnly)
                    <x-th right>Aksi</x-th>
                @endunless
            </x-slot>

            @forelse ($items as $k)
                @php
                    $bisaUbah = !$readOnly && $k->ta_aktif && $k->tanggal->gte($hariIni);
                    $lampau = $k->tanggal->lt($hariIni);
                @endphp
                <tr class="{{ $lampau ? 'bg-canvas text-ink-soft' : '' }}">
                    <x-td
                        class="whitespace-nowrap font-medium {{ $lampau ? '' : 'text-ink' }}">{{ $k->tanggal->translatedFormat('D, d M Y') }}</x-td>
                    <x-td class="whitespace-nowrap">{{ $jam($k->jam_mulai) }} - {{ $jam($k->jam_selesai) }}</x-td>
                    <x-td>{{ $k->kelas_nama }}</x-td>
                    <x-td>
                        {{ $k->mapel_nama }}
                        <p class="text-xs text-ink-soft">{{ $k->keterangan }}</p>
                    </x-td>
                    <x-td>{{ $k->guru_nama }}</x-td>
                    <x-td>{{ $k->ruang_nama }}</x-td>
                    <x-td>
                        @if ($k->jadwal_reguler_id)
                            <x-badge variant="info">Pengganti</x-badge>
                            @if ($k->asli_hari)
                                <p class="mt-1 text-xs text-ink-soft">
                                    Menggantikan {{ \App\Enums\Hari::tryFrom($k->asli_hari)?->label() }}
                                    {{ $jam($k->asli_mulai) }}-{{ $jam($k->asli_selesai) }},
                                    {{ $k->asli_mapel }}, {{ $k->asli_guru }}
                                </p>
                            @endif
                        @else
                            <x-badge>Tambahan</x-badge>
                        @endif
                    </x-td>
                    @unless ($readOnly)
                        <x-td class="whitespace-nowrap">
                            @if ($bisaUbah)
                                <div class="flex flex-wrap items-center justify-end gap-1">
                                    <x-btn :href="route('jadwal-khusus.edit', $k)" variant="ghost" size="sm">Ubah</x-btn>

                                    <x-action-form method="DELETE" :action="route('jadwal-khusus.destroy', $k)" confirm-title="Hapus jadwal khusus?"
                                        :confirm-message="'Jadwal khusus ' .
                                            $k->tanggal->translatedFormat('d M Y') .
                                            ' kelas ' .
                                            $k->kelas_nama .
                                            ' dihapus dari daftar. Datanya tetap tersimpan sebagai riwayat.' .
                                            ($k->jadwal_reguler_id
                                                ? ' Sesi reguler yang digantikan tampil kembali pada tanggal itu.'
                                                : '')" confirm-label="Hapus jadwal khusus" :danger="true">
                                        <x-btn type="submit" size="sm" variant="ghost-danger">Hapus</x-btn>
                                    </x-action-form>
                                </div>
                            @else
                                <span
                                    class="block text-right text-xs text-ink-soft">{{ $lampau ? 'Sudah lewat' : 'Hanya lihat' }}</span>
                            @endif
                        </x-td>
                    @endunless
                </tr>
            @empty
                <x-empty-row :cols="$kolom">
                    @if (request('kelas') || request('guru'))
                        Tidak ada jadwal khusus yang cocok dengan filter pada rentang ini.
                    @elseif ($readOnly)
                        Belum ada jadwal khusus pada rentang ini.
                    @else
                        Belum ada jadwal khusus pada rentang ini. Klik "Tambah jadwal khusus" untuk membuat yang pertama.
                    @endif
                </x-empty-row>
            @endforelse
        </x-data-table>

        <div class="mt-4">{{ $items->links() }}</div>
    @endunless
</x-app-layout>
