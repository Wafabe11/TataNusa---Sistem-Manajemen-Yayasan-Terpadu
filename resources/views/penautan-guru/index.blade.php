@php
    $readOnly = auth()->user()->isUnitReadOnly();
    $tgl = fn($d) => $d->translatedFormat('d M Y');
    $badge = [
        'MENUNGGU' => ['Menunggu', 'warning'],
        'DISETUJUI' => ['Disetujui', 'success'],
        'DITOLAK' => ['Ditolak', 'danger'],
        'DIBATALKAN' => ['Dibatalkan', 'neutral'],
    ];
    $kolom = $readOnly ? 5 : 6;
@endphp

<x-app-layout>
    <x-slot name="header">Permintaan Penautan Guru</x-slot>

    <x-slot name="actions">
        @unless ($readOnly)
            <x-btn :href="route('penautan-guru.create')">
                <x-heroicon-o-plus class="h-4 w-4" /> Ajukan penautan
            </x-btn>
        @endunless
    </x-slot>

    <x-flash />

    <x-alert variant="info" class="mb-4">
        Gunakan ini bila guru yang akan mengajar di unit Anda sudah terdaftar di unit lain. Administrator yayasan
        mencocokkan identitasnya,
        lalu menautkannya ke unit Anda tanpa membuat akun baru. Setelah tertaut, Anda tetap mengatur penugasan dan
        jadwalnya.
    </x-alert>

    <a href="{{ route('guru.index') }}"
        class="mb-3 inline-flex min-h-[44px] items-center gap-1 text-sm font-medium text-primary-800 hover:underline">
        <x-heroicon-o-arrow-left class="h-4 w-4" /> Kembali ke Guru & Akun
    </a>

    <x-data-table caption="Riwayat permintaan penautan guru">
        <x-slot name="head">
            <x-th>Diajukan</x-th>
            <x-th>Nama guru</x-th>
            <x-th>Unit asal</x-th>
            <x-th>Status</x-th>
            <x-th>Keterangan</x-th>
            @unless ($readOnly)
                <x-th right>Aksi</x-th>
            @endunless
        </x-slot>

        @forelse ($items as $p)
            <tr>
                <x-td class="whitespace-nowrap">{{ $tgl($p->created_at) }}</x-td>
                <x-td class="font-medium text-ink">
                    {{ $p->nama_guru }}
                    @if ($p->email || $p->nip_nidn)
                        <p class="text-xs font-normal text-ink-soft">
                            {{ $p->nip_nidn }}{{ $p->nip_nidn && $p->email ? ' / ' : '' }}{{ $p->email }}</p>
                    @endif
                </x-td>
                <x-td>{{ $p->unitAsal?->nama ?? 'Tidak diketahui' }}</x-td>
                <x-td>
                    <x-badge :variant="$badge[$p->status][1]">{{ $badge[$p->status][0] }}</x-badge>
                </x-td>
                <x-td class="text-sm">
                    @if ($p->status === 'DITOLAK')
                        <span class="text-ink">Alasan penolakan:</span> {{ $p->alasan_tolak }}
                    @elseif ($p->status === 'DISETUJUI')
                        {{ $p->langsung ? 'Ditautkan langsung oleh yayasan.' : 'Guru sudah tertaut ke unit Anda.' }}
                    @else
                        {{ $p->catatan ?? '-' }}
                    @endif
                </x-td>
                @unless ($readOnly)
                    <x-td class="whitespace-nowrap">
                        <div class="flex justify-end">
                            @if ($p->status === 'MENUNGGU')
                                <x-action-form method="PATCH" :action="route('penautan-guru.batalkan', $p)" confirm-title="Batalkan permintaan?"
                                    :confirm-message="'Permintaan penautan untuk ' .
                                        $p->nama_guru .
                                        ' dibatalkan dan tidak akan diproses.'" confirm-label="Batalkan permintaan" :danger="true">
                                    <x-btn type="submit" size="sm" variant="ghost-danger">Batalkan</x-btn>
                                </x-action-form>
                            @elseif ($p->status === 'DITOLAK')
                                <x-btn :href="route('penautan-guru.create')" variant="ghost" size="sm">Ajukan lagi</x-btn>
                            @endif
                        </div>
                    </x-td>
                @endunless
            </tr>
        @empty
            <x-empty-row :cols="$kolom">
                Belum ada permintaan. Klik "Ajukan penautan" bila ada guru dari unit lain yang akan mengajar di unit
                Anda.
            </x-empty-row>
        @endforelse
    </x-data-table>

    <div class="mt-4">{{ $items->links() }}</div>
</x-app-layout>
