@php $readOnly = auth()->user()->isUnitReadOnly(); @endphp

<x-app-layout>
    <x-slot name="header">Kelas</x-slot>

    <x-slot name="actions">
        @if (!$readOnly && $dipilih)
            <x-btn :href="route('kelas.create', ['ta' => $dipilih->id])">
                <x-heroicon-o-plus class="h-4 w-4" /> Tambah kelas
            </x-btn>
        @endif
    </x-slot>

    <x-flash />

    @if ($errors->any())
        <x-alert variant="danger" class="mb-4">{{ $errors->first() }}</x-alert>
    @endif

    @if ($tahunAjarans->isEmpty())
        <x-alert>
            Belum ada tahun ajaran di unit ini. Kelas selalu terikat pada satu tahun ajaran, jadi buat dulu di menu
            <a href="{{ route('tahun-ajaran.index') }}" class="font-semibold underline">Tahun Ajaran</a>.
        </x-alert>
    @else
        <p class="mb-4 text-sm text-ink-soft">Unit: <span class="font-medium text-ink">{{ $unit?->nama ?? '-' }}</span>
        </p>

        <form method="GET" action="{{ route('kelas.index') }}" class="mb-4 flex flex-wrap items-center gap-2">
            <div class="w-full sm:w-72">
                <label for="ta" class="sr-only">Tahun ajaran</label>
                <x-select name="ta">
                    @foreach ($tahunAjarans as $t)
                        <option value="{{ $t->id }}" @selected($dipilih->id === $t->id)>
                            {{ $t->nama }}{{ $t->is_active ? ' (aktif)' : ' (arsip)' }}
                        </option>
                    @endforeach
                </x-select>
            </div>
            <x-btn type="submit" variant="secondary">Terapkan</x-btn>
        </form>

        @unless ($readOnly)
            @php
                $sumberList = $tahunAjarans
                    ->where('id', '!=', $dipilih->id)
                    ->filter(fn($t) => ($jumlahKelas[$t->id] ?? 0) > 0);
                $kelasTujuan = $jumlahKelas[$dipilih->id] ?? 0;
            @endphp

            @if ($sumberList->isNotEmpty())
                <details class="mb-4 rounded-2xl border border-line bg-white shadow-card"
                    @if ($kelasTujuan === 0) open @endif>
                    <summary class="flex min-h-[44px] cursor-pointer items-center px-5 py-3 text-sm font-semibold text-ink">
                        Salin kelas dari tahun ajaran lain ke {{ $dipilih->nama }}
                    </summary>

                    <div class="border-t border-line p-5">
                        <x-action-form :block="true" :action="route('kelas.salin')" confirm-title="Salin kelas?" :confirm-message="'Salin kelas aktif beserta anggota saat ini dari {nilai} ke ' .
                            $dipilih->nama .
                            '? Kelas yang namanya sama dilewati, dan data di tahun ajaran sumber tidak diubah.'"
                            confirm-label="Salin kelas" confirm-field="sumber">
                            <input type="hidden" name="target" value="{{ $dipilih->id }}">

                            <x-field name="sumber" label="Salin dari">
                                <x-select name="sumber" required class="sm:w-96">
                                    @foreach ($sumberList as $t)
                                        <option value="{{ $t->id }}">
                                            {{ $t->nama }}{{ $t->is_active ? ' (aktif)' : ' (arsip)' }},
                                            {{ $jumlahKelas[$t->id] }} kelas aktif
                                        </option>
                                    @endforeach
                                </x-select>
                            </x-field>

                            @if ($kelasTujuan > 0)
                                <x-alert class="mt-3">
                                    {{ $dipilih->nama }} sudah memiliki {{ $kelasTujuan }} kelas aktif. Kelas yang
                                    namanya sama akan dilewati, bukan ditimpa.
                                </x-alert>
                            @endif

                            <ul class="mt-3 list-inside list-disc space-y-1 text-xs text-ink-soft">
                                <li>Yang disalin: kelas aktif (nama, tingkat, wali kelas jika masih guru aktif) dan anggota
                                    yang saat ini masih tercatat.</li>
                                <li>Tanggal mulai anggota di kelas baru adalah awal tahun ajaran {{ $dipilih->nama }}.</li>
                                <li>Siswa nonaktif, kelas nonaktif, dan riwayat anggota tidak ikut. Nonaktifkan siswa yang
                                    sudah lulus sebelum menyalin.</li>
                                <li>Data di tahun ajaran sumber tidak diubah. Setelah menyalin, sesuaikan nama dan tingkat
                                    kelas untuk kenaikan kelas.</li>
                            </ul>

                            <x-btn type="submit" class="mt-4">Salin ke {{ $dipilih->nama }}</x-btn>
                        </x-action-form>
                    </div>
                </details>
            @endif
        @endunless

        <x-data-table caption="Daftar kelas">
            <x-slot name="head">
                <x-th>Nama kelas</x-th>
                <x-th>Tingkat</x-th>
                <x-th>Wali kelas</x-th>
                <x-th>Siswa</x-th>
                <x-th>Status</x-th>
                @unless ($readOnly)
                    <x-th right>Aksi</x-th>
                @endunless
            </x-slot>

            @forelse ($items as $k)
                <tr class="{{ $k->is_active ? '' : 'bg-canvas text-ink-soft' }}">
                    <x-td class="font-medium {{ $k->is_active ? 'text-ink' : '' }}">{{ $k->nama }}</x-td>
                    <x-td>{{ $k->tingkat }}</x-td>
                    <x-td>{{ $k->waliKelas?->nama_lengkap ?? '-' }}</x-td>
                    <x-td>
                        <a href="{{ route('kelas.anggota', $k) }}"
                            class="font-medium text-primary-800 underline-offset-2 hover:underline">
                            {{ $k->siswa_count }} siswa
                        </a>
                    </x-td>
                    <x-td>
                        <x-badge :variant="$k->is_active ? 'success' : 'neutral'">{{ $k->is_active ? 'Aktif' : 'Nonaktif' }}</x-badge>
                    </x-td>
                    @unless ($readOnly)
                        <x-td class="whitespace-nowrap">
                            <div class="flex flex-wrap items-center justify-end gap-1">
                                <x-btn :href="route('kelas.edit', $k)" variant="ghost" size="sm">Ubah</x-btn>

                                <x-action-form method="PATCH" :action="route('kelas.status', $k)" :confirm-title="$k->is_active ? 'Nonaktifkan kelas?' : 'Aktifkan kelas?'" :confirm-message="$k->is_active
                                    ? 'Kelas ' .
                                        $k->nama .
                                        ' tidak bisa menerima anggota atau penugasan baru. Data yang sudah ada tetap tersimpan.'
                                    : 'Kelas ' . $k->nama . ' akan bisa menerima anggota dan penugasan lagi.'"
                                    :confirm-label="$k->is_active ? 'Nonaktifkan' : 'Aktifkan'">
                                    <x-btn type="submit" size="sm" :variant="$k->is_active ? 'ghost-warning' : 'ghost-success'">
                                        {{ $k->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </x-btn>
                                </x-action-form>

                                <x-action-form method="DELETE" :action="route('kelas.destroy', $k)" confirm-title="Hapus kelas permanen?"
                                    :confirm-message="'Kelas ' .
                                        $k->nama .
                                        ' dihapus permanen dan tidak bisa dikembalikan. Kelas yang pernah memiliki anggota atau sudah dipakai penugasan tidak bisa dihapus, dan sebaiknya cukup dinonaktifkan.'" confirm-label="Hapus permanen" :danger="true" :type-to-confirm="$k->nama">
                                    <x-btn type="submit" size="sm" variant="ghost-danger">Hapus</x-btn>
                                </x-action-form>
                            </div>
                        </x-td>
                    @endunless
                </tr>
            @empty
                <x-empty-row :cols="$readOnly ? 5 : 6">
                    @if ($readOnly)
                        Belum ada kelas di tahun ajaran ini.
                    @else
                        Belum ada kelas di tahun ajaran ini. Klik "Tambah kelas" untuk membuat yang pertama, atau salin
                        dari tahun ajaran lain.
                    @endif
                </x-empty-row>
            @endforelse
        </x-data-table>
    @endif
</x-app-layout>
