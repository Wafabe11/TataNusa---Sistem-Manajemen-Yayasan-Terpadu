@php
    $periode = $periode ?? null;
    $edit = $periode !== null;
    $penuh = !$edit || $periode->tanggal_mulai->gte(\Carbon\Carbon::today());
    $kelasList = $kelasList ?? collect();
    $kelasTerpilih = collect(old('kelas_id', $edit ? $periode->kelas->pluck('id')->all() : []))
        ->map(fn($v) => (string) $v)
        ->values();
    $seluruh = (string) old('seluruh_unit', $edit ? ($periode->seluruh_unit ? '1' : '0') : '1');
    $minMulai = $ta ? max(\Carbon\Carbon::today()->toDateString(), $ta->tanggal_mulai->toDateString()) : '';
    $minSelesai = $edit && !$penuh ? \Carbon\Carbon::today()->toDateString() : $minMulai;
    $maks = $ta ? $ta->tanggal_selesai->toDateString() : '';
@endphp

<x-app-layout>
    <x-slot name="header">{{ $edit ? 'Ubah Periode' : 'Tambah Periode' }}</x-slot>

    <x-flash />

    @if (!$edit && !$ta)
        <x-alert class="max-w-3xl">
            Unit ini belum memiliki tahun ajaran aktif. Periode hanya bisa dibuat untuk tahun ajaran yang sedang aktif.
            Aktifkan di menu <a href="{{ route('tahun-ajaran.index') }}" class="font-semibold underline">Tahun Ajaran</a>.
        </x-alert>
    @else
        <form method="POST" action="{{ $edit ? route('periode.update', $periode) : route('periode.store') }}"
            class="max-w-3xl" x-data="{ seluruh: @js($seluruh), dipilih: @js($kelasTerpilih) }">
            @csrf
            @if ($edit)
                @method('PUT')
            @endif

            <x-card>
                <div class="space-y-5">
                    <x-field name="nama" label="Nama periode"
                        hint="Contoh: UTS Ganjil 2026, UAS Genap 2027, atau Libur Semester.">
                        <x-input name="nama" :value="$periode?->nama" required maxlength="255" />
                    </x-field>

                    @if ($penuh)
                        <div class="grid gap-5 sm:grid-cols-2">
                            <x-field name="tanggal_mulai" label="Tanggal mulai" hint="Hari ini atau mendatang.">
                                <x-input name="tanggal_mulai" type="date" required :value="$periode?->tanggal_mulai?->toDateString()"
                                    min="{{ $minMulai }}" max="{{ $maks }}" />
                            </x-field>

                            <x-field name="tanggal_selesai" label="Tanggal selesai">
                                <x-input name="tanggal_selesai" type="date" required :value="$periode?->tanggal_selesai?->toDateString()"
                                    min="{{ $minSelesai }}" max="{{ $maks }}" />
                            </x-field>
                        </div>

                        <fieldset>
                            <legend class="text-sm font-medium text-ink">Jadwal reguler yang dihentikan</legend>
                            <div class="mt-2 space-y-2">
                                <label
                                    class="flex min-h-[44px] cursor-pointer items-center gap-3 rounded-xl border border-line px-4 py-2 text-sm hover:bg-primary-50">
                                    <input type="radio" name="seluruh_unit" value="1" x-model="seluruh"
                                        class="h-4 w-4 border-primary-500 text-primary-800 focus:ring-primary-700">
                                    <span><span class="font-medium text-ink">Seluruh unit</span> <span
                                            class="text-ink-soft">(semua kelas di unit ini)</span></span>
                                </label>
                                <label
                                    class="flex min-h-[44px] cursor-pointer items-center gap-3 rounded-xl border border-line px-4 py-2 text-sm hover:bg-primary-50">
                                    <input type="radio" name="seluruh_unit" value="0" x-model="seluruh"
                                        class="h-4 w-4 border-primary-500 text-primary-800 focus:ring-primary-700">
                                    <span><span class="font-medium text-ink">Kelas tertentu</span> <span
                                            class="text-ink-soft">(kelas lain tetap belajar normal)</span></span>
                                </label>
                            </div>
                            @error('seluruh_unit')
                                <p class="mt-1.5 text-sm text-red-700">{{ $message }}</p>
                            @enderror
                        </fieldset>

                        <fieldset x-show="seluruh === '0'" x-cloak>
                            <legend class="text-sm font-medium text-ink">Pilih kelas</legend>
                            @if ($kelasList->isEmpty())
                                <p class="mt-2 text-sm text-ink-soft">Belum ada kelas aktif di tahun ajaran ini.</p>
                            @else
                                <div
                                    class="mt-2 max-h-72 divide-y divide-line overflow-y-auto rounded-xl border border-line">
                                    @foreach ($kelasList as $k)
                                        <label
                                            class="flex min-h-[44px] cursor-pointer items-center gap-3 px-4 py-2 text-sm hover:bg-primary-50">
                                            <input type="checkbox" name="kelas_id[]" value="{{ $k->id }}"
                                                x-model="dipilih"
                                                class="h-4 w-4 rounded border-primary-500 text-primary-800 focus:ring-primary-700">
                                            <span class="font-medium text-ink">{{ $k->nama }}</span>
                                            <span class="text-xs text-ink-soft">tingkat {{ $k->tingkat }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            @endif
                            @error('kelas_id')
                                <p class="mt-1.5 text-sm text-red-700">{{ $message }}</p>
                            @enderror
                            @error('kelas_id.*')
                                <p class="mt-1.5 text-sm text-red-700">{{ $message }}</p>
                            @enderror
                        </fieldset>
                    @else
                        <div class="rounded-xl bg-canvas px-4 py-3 text-sm">
                            <p class="font-medium text-ink">
                                Sedang berjalan sejak {{ $periode->tanggal_mulai->translatedFormat('d M Y') }}
                                ({{ $periode->seluruh_unit ? 'seluruh unit' : 'kelas ' . $periode->kelas->sortBy('nama')->pluck('nama')->implode(', ') }})
                            </p>
                            <p class="mt-1 text-xs text-ink-soft">
                                Karena sudah dimulai, hanya nama dan tanggal selesai yang bisa diubah. Tanggal mulai dan
                                cakupan terkunci agar tanggal yang sudah berjalan tidak berubah.
                            </p>
                        </div>

                        <x-field name="tanggal_selesai" label="Tanggal selesai"
                            hint="Minimal hari ini. Isi hari ini untuk mengakhiri periode sekarang.">
                            <x-input name="tanggal_selesai" type="date" required :value="$periode->tanggal_selesai->toDateString()"
                                min="{{ $minSelesai }}" max="{{ $maks }}" />
                        </x-field>
                    @endif
                </div>

                <x-alert variant="info" class="mt-5">
                    Selama periode, jadwal reguler yang tercakup tidak tampil dan tidak dihitung bentrok. Jadwal khusus
                    tetap berlaku.
                </x-alert>

                <div class="mt-6 flex flex-wrap items-center gap-3">
                    <x-btn type="submit">{{ $edit ? 'Simpan perubahan' : 'Simpan periode' }}</x-btn>
                    <x-btn :href="route('periode.index')" variant="ghost">Batal</x-btn>
                </div>
            </x-card>
        </form>

        @if ($edit && $penuh)
            <x-card class="mt-6 max-w-3xl">
                <h2 class="text-base font-semibold text-ink">Batalkan periode</h2>
                <p class="mt-1 text-sm text-ink-soft">
                    Jadwal reguler akan berlaku kembali pada seluruh tanggal periode ini. Pembatalan dicatat beserta
                    alasannya dan tidak bisa dikembalikan.
                </p>

                <x-action-form method="PATCH" :block="true" class="mt-4" :action="route('periode.batalkan', $periode)"
                    confirm-title="Batalkan periode?" :confirm-message="'Periode ' .
                        $periode->nama .
                        ' dibatalkan dan jadwal reguler berlaku kembali pada tanggal itu.'" confirm-label="Batalkan periode"
                    :danger="true">
                    <x-field name="alasan_batal" label="Alasan pembatalan">
                        <x-input name="alasan_batal" required maxlength="255" />
                    </x-field>

                    <x-btn type="submit" variant="danger" class="mt-4">Batalkan periode</x-btn>
                </x-action-form>
            </x-card>
        @endif
    @endif
</x-app-layout>
