@php
    $jadwal = $jadwal ?? null;
    $edit = $jadwal !== null;
    $penugasan = $penugasan ?? collect();
    $kelasList = $kelasList ?? collect();
    $kelasDipilih = $kelasDipilih ?? null;
    $p = $edit ? $jadwal->penugasan : null;
@endphp

<x-app-layout>
    <x-slot name="header">{{ $edit ? 'Ubah Jadwal' : 'Tambah Jadwal' }}</x-slot>

    <x-flash />

    @if (!$edit && !$ta)
        <x-alert class="max-w-3xl">
            Unit ini belum memiliki tahun ajaran aktif. Jadwal hanya bisa dibuat untuk tahun ajaran yang sedang aktif.
            Aktifkan di menu <a href="{{ route('tahun-ajaran.index') }}" class="font-semibold underline">Tahun Ajaran</a>.
        </x-alert>
    @elseif (!$edit && $penugasan->isEmpty())
        <x-alert class="max-w-3xl">
            Belum ada penugasan mengajar yang aktif di tahun ajaran {{ $ta->nama }}. Jadwal dibuat dari penugasan,
            jadi buat dulu di menu
            <a href="{{ route('penugasan-mengajar.create', ['ta' => $ta->id]) }}"
                class="font-semibold underline">Penugasan Mengajar</a>.
        </x-alert>
    @elseif ($ruangList->isEmpty())
        <x-alert class="max-w-3xl">
            Belum ada ruang aktif. Buat dulu di menu <a href="{{ route('ruang.create') }}"
                class="font-semibold underline">Ruang</a>.
        </x-alert>
    @else
        <form method="POST" action="{{ $edit ? route('jadwal.update', $jadwal) : route('jadwal.store') }}"
            class="max-w-3xl"
            @unless ($edit)
              x-data="{
                  kelas: @js((string) old('kelas_filter', $kelasDipilih)),
                  pens: @js($penugasan),
                  oldPen: @js((string) old('penugasan_id', '')),
                  get tampil() { return this.pens.filter(p => String(p.kelas_id) === this.kelas); }
              }"
              @endunless>
            @csrf
            @if ($edit)
                @method('PUT')
            @endif

            <x-card>
                <div class="space-y-5">
                    @if ($edit)
                        <div class="rounded-xl bg-canvas px-4 py-3 text-sm">
                            <p class="font-medium text-ink">{{ $p->mataPelajaran->nama }} &middot; kelas
                                {{ $p->kelas->nama }}</p>
                            <p class="text-ink-soft">{{ $p->guru->nama_lengkap }} &middot; {{ $ta->nama }}</p>
                            <p class="mt-1 text-xs text-ink-soft">Guru, mata pelajaran, dan kelas tidak bisa diganti.
                                Untuk menggantinya, hapus slot ini lalu buat yang baru.</p>
                        </div>
                    @else
                        <x-field name="kelas_filter" label="Kelas"
                            hint="Hanya kelas yang sudah punya penugasan mengajar di tahun ajaran {{ $ta->nama }}.">
                            <x-select name="kelas_filter" x-model="kelas">
                                <option value="">Pilih kelas</option>
                                @foreach ($kelasList as $k)
                                    <option value="{{ $k->id }}">{{ $k->nama }} (tingkat
                                        {{ $k->tingkat }})</option>
                                @endforeach
                            </x-select>
                        </x-field>

                        <x-field name="penugasan_id" label="Mata pelajaran dan guru">
                            <x-select name="penugasan_id" required>
                                <option value="">Pilih mata pelajaran dan guru</option>
                                <template x-for="p in tampil" :key="p.id">
                                    <option :value="p.id" x-text="p.label" :selected="String(p.id) === oldPen">
                                    </option>
                                </template>
                            </x-select>
                        </x-field>
                    @endif

                    <div class="grid gap-5 sm:grid-cols-3">
                        <x-field name="hari" label="Hari">
                            <x-select name="hari" required>
                                <option value="">Pilih hari</option>
                                @foreach (\App\Enums\Hari::cases() as $h)
                                    <option value="{{ $h->value }}" @selected(old('hari', $jadwal?->hari?->value) === $h->value)>
                                        {{ $h->label() }}</option>
                                @endforeach
                            </x-select>
                        </x-field>

                        <x-field name="jam_mulai" label="Jam mulai">
                            <x-input name="jam_mulai" type="time" required :value="$jadwal ? substr($jadwal->jam_mulai, 0, 5) : null" />
                        </x-field>

                        <x-field name="jam_selesai" label="Jam selesai">
                            <x-input name="jam_selesai" type="time" required :value="$jadwal ? substr($jadwal->jam_selesai, 0, 5) : null" />
                        </x-field>
                    </div>

                    <x-field name="ruang_id" label="Ruang">
                        <x-select name="ruang_id" required>
                            <option value="">Pilih ruang</option>
                            @foreach ($ruangList as $r)
                                <option value="{{ $r->id }}" @selected((string) old('ruang_id', $jadwal?->ruang_id) === (string) $r->id)>
                                    {{ $r->nama_kode }}{{ $r->gedung ? ' (' . $r->gedung . ')' : '' }}{{ $r->is_active ? '' : ' - nonaktif' }}
                                </option>
                            @endforeach
                        </x-select>
                    </x-field>
                </div>

                <x-alert variant="info" class="mt-5">
                    <ul class="list-inside list-disc space-y-1">
                        <li>Sistem memeriksa bentrokan guru (termasuk di unit lain), ruang, dan kelas. Slot yang bentrok
                            tidak bisa disimpan.</li>
                        <li>Jam beruntun boleh: jam selesai 08:30 dan jam mulai 08:30 tidak dianggap bentrok.</li>
                        <li>Satu mata pelajaran boleh punya beberapa slot per minggu (misalnya dua hari berbeda).</li>
                    </ul>
                </x-alert>

                <div class="mt-6 flex flex-wrap items-center gap-3">
                    <x-btn type="submit">{{ $edit ? 'Simpan perubahan' : 'Simpan' }}</x-btn>
                    @unless ($edit)
                        <x-btn type="submit" name="lagi" value="1" variant="secondary">Simpan dan tambah
                            lagi</x-btn>
                    @endunless
                    <x-btn :href="route('jadwal.index', ['ta' => $ta?->id])" variant="ghost">Batal</x-btn>
                </div>
            </x-card>
        </form>
    @endif

    @include('jadwal._konflik')
</x-app-layout>
