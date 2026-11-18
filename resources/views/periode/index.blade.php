@php
    $readOnly = auth()->user()->isUnitReadOnly();
    $hariIni = \Carbon\Carbon::today();
    $tgl = fn($d) => $d->translatedFormat('d M Y');
    $kolom = $readOnly ? 4 : 5;
@endphp

<x-app-layout>
    <x-slot name="header">Periode</x-slot>

    <x-slot name="actions">
        @if ($ta && !$readOnly)
            <x-btn :href="route('periode.create')">
                <x-heroicon-o-plus class="h-4 w-4" /> Tambah periode
            </x-btn>
        @endif
    </x-slot>

    @include('jadwal._tab', ['aktif' => 'periode'])

    <x-flash />

    <x-alert variant="info" class="mb-4">
        Periode menghentikan <strong>jadwal reguler</strong> pada rentang tanggal tertentu (UTS, UAS, atau libur) untuk
        seluruh unit atau kelas tertentu.
        Selama periode, hanya jadwal khusus yang berlaku, dan sesi reguler tidak dihitung bentrok, termasuk saat guru
        yang sama diperiksa dari unit lain.
        Unit lain tidak terpengaruh.
    </x-alert>

    @unless ($ta)
        <x-alert class="mb-4">
            Unit ini belum memiliki tahun ajaran aktif. Periode hanya bisa dibuat untuk tahun ajaran yang sedang aktif.
            Aktifkan di menu <a href="{{ route('tahun-ajaran.index') }}" class="font-semibold underline">Tahun Ajaran</a>.
        </x-alert>
    @endunless

    <p class="mb-4 text-sm text-ink-soft">Unit: <span class="font-medium text-ink">{{ $unit?->nama ?? '-' }}</span></p>

    <x-data-table caption="Daftar periode penghentian jadwal reguler">
        <x-slot name="head">
            <x-th>Nama</x-th>
            <x-th>Rentang tanggal</x-th>
            <x-th>Cakupan</x-th>
            <x-th>Status</x-th>
            @unless ($readOnly)
                <x-th right>Aksi</x-th>
            @endunless
        </x-slot>

        @forelse ($items as $p)
            @php
                if ($p->dibatalkan_pada) {
                    $status = ['Dibatalkan', 'neutral'];
                } elseif ($p->tanggal_selesai->lt($hariIni)) {
                    $status = ['Selesai', 'neutral'];
                } elseif ($p->tanggal_mulai->lte($hariIni)) {
                    $status = ['Berjalan', 'success'];
                } else {
                    $status = ['Akan datang', 'info'];
                }

                $bisaUbah = !$readOnly && !$p->dibatalkan_pada && $p->tanggal_selesai->gte($hariIni);
                $tidakAktif = $p->dibatalkan_pada || $p->tanggal_selesai->lt($hariIni);
            @endphp
            <tr class="{{ $tidakAktif ? 'bg-canvas text-ink-soft' : '' }}">
                <x-td class="font-medium {{ $tidakAktif ? '' : 'text-ink' }}">{{ $p->nama }}</x-td>
                <x-td class="whitespace-nowrap">{{ $tgl($p->tanggal_mulai) }} sampai
                    {{ $tgl($p->tanggal_selesai) }}</x-td>
                <x-td>
                    @if ($p->seluruh_unit)
                        Seluruh unit
                    @else
                        Kelas {{ $p->kelas->sortBy('nama')->pluck('nama')->implode(', ') }}
                    @endif
                </x-td>
                <x-td>
                    <x-badge :variant="$status[1]">{{ $status[0] }}</x-badge>
                    @if ($p->dibatalkan_pada && $p->alasan_batal)
                        <p class="mt-1 text-xs text-ink-soft">{{ $p->alasan_batal }}</p>
                    @endif
                </x-td>
                @unless ($readOnly)
                    <x-td class="whitespace-nowrap">
                        <div class="flex justify-end">
                            @if ($bisaUbah)
                                <x-btn :href="route('periode.edit', $p)" variant="ghost" size="sm">Ubah</x-btn>
                            @else
                                <span class="text-xs text-ink-soft">Hanya lihat</span>
                            @endif
                        </div>
                    </x-td>
                @endunless
            </tr>
        @empty
            <x-empty-row :cols="$kolom">
                @if ($readOnly)
                    Belum ada periode di unit ini.
                @else
                    Belum ada periode. Klik "Tambah periode" untuk membuat yang pertama.
                @endif
            </x-empty-row>
        @endforelse
    </x-data-table>

    <div class="mt-4">{{ $items->links() }}</div>
</x-app-layout>
