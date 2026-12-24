@php
    $tgl = fn($d) => $d->translatedFormat('d M Y, H:i');
    $menunggu = $permintaan->status === 'MENUNGGU';
    $badge = [
        'MENUNGGU' => ['Menunggu', 'warning'],
        'DISETUJUI' => ['Disetujui', 'success'],
        'DITOLAK' => ['Ditolak', 'danger'],
        'DIBATALKAN' => ['Dibatalkan', 'neutral'],
    ][$permintaan->status];
@endphp

<x-app-layout>
    <x-slot name="header">Tinjau Permintaan Penautan</x-slot>

    <x-flash />

    <a href="{{ route('permintaan-penautan.index') }}"
        class="mb-3 inline-flex min-h-[44px] items-center gap-1 text-sm font-medium text-primary-800 hover:underline">
        <x-heroicon-o-arrow-left class="h-4 w-4" /> Kembali ke daftar
    </a>

    <x-card class="mb-6 max-w-3xl">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h2 class="text-base font-semibold text-ink">{{ $permintaan->nama_guru }}</h2>
            <x-badge :variant="$badge[1]">{{ $badge[0] }}</x-badge>
        </div>

        <dl class="mt-4 grid gap-4 text-sm sm:grid-cols-2">
            <div>
                <dt class="text-ink-soft">Unit pemohon</dt>
                <dd class="font-medium text-ink">{{ $permintaan->unit->nama }}</dd>
            </div>
            <div>
                <dt class="text-ink-soft">Diajukan oleh</dt>
                <dd class="font-medium text-ink">{{ $permintaan->pengaju->name }}, {{ $tgl($permintaan->created_at) }}
                </dd>
            </div>
            <div>
                <dt class="text-ink-soft">Unit asal yang diketahui</dt>
                <dd class="font-medium text-ink">{{ $permintaan->unitAsal?->nama ?? 'Tidak diketahui' }}</dd>
            </div>
            <div>
                <dt class="text-ink-soft">Email</dt>
                <dd class="font-medium text-ink">{{ $permintaan->email ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-ink-soft">NIP / NIDN</dt>
                <dd class="font-medium text-ink">{{ $permintaan->nip_nidn ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-ink-soft">Catatan</dt>
                <dd class="font-medium text-ink">{{ $permintaan->catatan ?? '-' }}</dd>
            </div>
        </dl>

        @unless ($menunggu)
            <div class="mt-4 rounded-xl bg-canvas px-4 py-3 text-sm">
                @if ($permintaan->status === 'DISETUJUI')
                    <p class="font-medium text-ink">
                        Disetujui{{ $permintaan->langsung ? ' (ditautkan langsung)' : '' }}
                        @if ($permintaan->pemutus)
                            oleh {{ $permintaan->pemutus->name }}
                        @endif
                        @if ($permintaan->diputuskan_pada)
                            , {{ $tgl($permintaan->diputuskan_pada) }}
                        @endif
                    </p>
                    @if ($permintaan->guru)
                        <p class="text-ink-soft">Guru yang ditautkan: {{ $permintaan->guru->nama_lengkap }}</p>
                    @endif
                @elseif ($permintaan->status === 'DITOLAK')
                    <p class="font-medium text-ink">Ditolak oleh {{ $permintaan->pemutus?->name }},
                        {{ $permintaan->diputuskan_pada ? $tgl($permintaan->diputuskan_pada) : '' }}</p>
                    <p class="text-ink-soft">Alasan: {{ $permintaan->alasan_tolak }}</p>
                @else
                    <p class="font-medium text-ink">Dibatalkan oleh
                        pemohon{{ $permintaan->dibatalkan_pada ? ', ' . $tgl($permintaan->dibatalkan_pada) : '' }}</p>
                @endif
            </div>
        @endunless
    </x-card>

    @if ($menunggu)
        <section aria-labelledby="judul-cocok" class="mb-6 max-w-3xl">
            <h2 id="judul-cocok" class="text-base font-semibold text-ink">Cocokkan dengan guru yang sudah terdaftar</h2>
            <p class="mb-3 mt-1 text-sm text-ink-soft">
                Cari berdasarkan nama, NIP/NIDN, atau email, lalu pilih guru yang sama orangnya. Jangan menyetujui bila
                ragu: tolak dengan alasan,
                dan pemohon bisa mengajukan lagi dengan keterangan lebih lengkap.
            </p>

            <form method="GET" action="{{ route('permintaan-penautan.show', $permintaan) }}"
                class="mb-4 flex flex-wrap items-center gap-2">
                <div class="w-full sm:w-80">
                    <label for="q" class="sr-only">Cari guru</label>
                    <x-input name="q" type="search" :value="$q" placeholder="Nama, NIP/NIDN, atau email" />
                </div>
                <x-btn type="submit" variant="secondary">Cari</x-btn>
            </form>

            @if ($kandidat->isEmpty())
                <x-alert variant="info">Tidak ada guru yang cocok dengan pencarian ini. Ubah kata kunci, atau tolak
                    permintaan bila guru memang belum terdaftar.</x-alert>
            @else
                <x-action-form :block="true" :action="route('permintaan-penautan.setujui', $permintaan)" confirm-title="Setujui dan tautkan?"
                    :confirm-message="'Guru yang dipilih ditautkan ke ' .
                        $permintaan->unit->nama .
                        '. Tidak ada akun baru yang dibuat.'" confirm-label="Setujui dan tautkan">
                    <fieldset>
                        <legend class="sr-only">Pilih guru yang cocok</legend>
                        <div class="divide-y divide-line overflow-hidden rounded-xl border border-line bg-white">
                            @foreach ($kandidat as $k)
                                @php $sudah = $k->assignments->contains('unit_id', $permintaan->unit_id); @endphp
                                <label
                                    class="flex min-h-[44px] items-start gap-3 px-4 py-3 text-sm {{ $sudah ? 'bg-canvas text-ink-soft' : 'cursor-pointer hover:bg-primary-50' }}">
                                    <input type="radio" name="guru_id" value="{{ $k->id }}"
                                        @disabled($sudah)
                                        class="mt-1 h-4 w-4 border-primary-500 text-primary-800 focus:ring-primary-700">
                                    <span class="min-w-0">
                                        <span
                                            class="font-medium {{ $sudah ? '' : 'text-ink' }}">{{ $k->nama_lengkap }}</span>
                                        <span
                                            class="block text-xs text-ink-soft">{{ $k->nip_nidn ?? 'Tanpa NIP/NIDN' }}
                                            &middot; {{ $k->email }}</span>
                                        <span class="mt-1 flex flex-wrap gap-1">
                                            @foreach ($k->assignments as $a)
                                                <x-badge
                                                    :variant="$a->is_active ? 'success' : 'neutral'">{{ $a->unit->nama }}{{ $a->is_active ? '' : ' (nonaktif)' }}</x-badge>
                                            @endforeach
                                        </span>
                                        @if ($sudah)
                                            <span class="mt-1 block text-xs">Sudah tertaut ke unit pemohon.</span>
                                        @endif
                                    </span>
                                </label>
                            @endforeach
                        </div>
                        @error('guru_id')
                            <p class="mt-1.5 text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </fieldset>

                    <x-btn type="submit" class="mt-4">Setujui dan tautkan</x-btn>
                </x-action-form>
            @endif
        </section>

        <x-card class="max-w-3xl">
            <h2 class="text-base font-semibold text-ink">Tolak permintaan</h2>
            <x-action-form :block="true" class="mt-3" :action="route('permintaan-penautan.tolak', $permintaan)" confirm-title="Tolak permintaan?"
                :confirm-message="'Permintaan untuk ' .
                    $permintaan->nama_guru .
                    ' ditolak. Pemohon melihat alasannya dan boleh mengajukan lagi.'" confirm-label="Tolak permintaan" :danger="true">
                <x-field name="alasan" label="Alasan penolakan">
                    <x-input name="alasan" required maxlength="255" />
                </x-field>

                <x-btn type="submit" variant="danger" class="mt-4">Tolak permintaan</x-btn>
            </x-action-form>
        </x-card>
    @endif
</x-app-layout>
