@php
    $tgl = fn($d) => $d->translatedFormat('d M Y');
    $badge = [
        'MENUNGGU' => ['Menunggu', 'warning'],
        'DISETUJUI' => ['Disetujui', 'success'],
        'DITOLAK' => ['Ditolak', 'danger'],
        'DIBATALKAN' => ['Dibatalkan', 'neutral'],
    ];
    $pilihan = [
        'MENUNGGU' => 'Menunggu',
        'DISETUJUI' => 'Disetujui',
        'DITOLAK' => 'Ditolak',
        'DIBATALKAN' => 'Dibatalkan',
        'SEMUA' => 'Semua',
    ];
@endphp

<x-app-layout>
    <x-slot name="header">Permintaan Penautan</x-slot>

    <x-flash />

    <p class="mb-4 text-sm text-ink-soft">
        <span class="font-medium text-ink">{{ $jumlah['MENUNGGU'] ?? 0 }}</span> permintaan menunggu keputusan.
        Menyetujui menautkan guru yang sudah ada ke unit pemohon, tanpa membuat identitas atau akun baru.
    </p>

    <form method="GET" action="{{ route('permintaan-penautan.index') }}" class="mb-4 flex flex-wrap items-center gap-2">
        <div class="w-full sm:w-56">
            <label for="status" class="sr-only">Status</label>
            <x-select name="status">
                @foreach ($pilihan as $nilai => $label)
                    <option value="{{ $nilai }}" @selected($status === $nilai)>{{ $label }}</option>
                @endforeach
            </x-select>
        </div>
        <x-btn type="submit" variant="secondary">Terapkan</x-btn>
    </form>

    <x-data-table caption="Daftar permintaan penautan guru">
        <x-slot name="head">
            <x-th>Diajukan</x-th>
            <x-th>Unit pemohon</x-th>
            <x-th>Nama guru</x-th>
            <x-th>Unit asal</x-th>
            <x-th>Status</x-th>
            <x-th right>Aksi</x-th>
        </x-slot>

        @forelse ($items as $p)
            <tr>
                <x-td class="whitespace-nowrap">{{ $tgl($p->created_at) }}</x-td>
                <x-td>{{ $p->unit->nama }}</x-td>
                <x-td class="font-medium text-ink">
                    {{ $p->nama_guru }}
                    @if ($p->langsung)
                        <x-badge class="ml-1">Langsung</x-badge>
                    @endif
                </x-td>
                <x-td>{{ $p->unitAsal?->nama ?? 'Tidak diketahui' }}</x-td>
                <x-td><x-badge :variant="$badge[$p->status][1]">{{ $badge[$p->status][0] }}</x-badge></x-td>
                <x-td class="whitespace-nowrap">
                    <div class="flex justify-end">
                        <x-btn :href="route('permintaan-penautan.show', $p)" variant="ghost" size="sm">
                            {{ $p->status === 'MENUNGGU' ? 'Tinjau' : 'Lihat' }}
                        </x-btn>
                    </div>
                </x-td>
            </tr>
        @empty
            <x-empty-row :cols="6">
                @if ($status === 'MENUNGGU')
                    Tidak ada permintaan yang menunggu.
                @else
                    Tidak ada permintaan dengan status ini.
                @endif
            </x-empty-row>
        @endforelse
    </x-data-table>

    <div class="mt-4">{{ $items->links() }}</div>
</x-app-layout>
