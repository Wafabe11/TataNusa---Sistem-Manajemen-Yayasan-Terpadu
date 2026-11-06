@php
    $jadwal = $jadwal ?? null;
    $edit = $jadwal !== null;
    $penugasan = $penugasan ?? collect();
    $kelasList = $kelasList ?? collect();
    $kelasDipilih = $kelasDipilih ?? null;
@endphp

<x-app-layout>
    <x-slot name="header">{{ $edit ? 'Ubah Jadwal' : 'Tambah Jadwal' }}</x-slot>

    @if (session('status'))
        <div role="status" class="mb-4 max-w-3xl rounded-xl bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('status') }}</div>
    @endif

    @if (session('error'))
        <div role="alert" class="mb-4 max-w-3xl rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700">
            {{ session('error') }}</div>
    @endif

    @if (!$edit && !$ta)
        <div class="max-w-3xl rounded-xl border border-amber-300 bg-amber-50 p-5 text-sm text-amber-800">
            Unit ini belum memiliki tahun ajaran aktif. Jadwal hanya bisa dibuat untuk tahun ajaran yang sedang aktif.
            Aktifkan di menu <a href="{{ route('tahun-ajaran.index') }}" class="font-semibold underline">Tahun Ajaran</a>.
        </div>
    @elseif (!$edit && $penugasan->isEmpty())
        <div class="max-w-3xl rounded-xl border border-amber-300 bg-amber-50 p-5 text-sm text-amber-800">
            Belum ada penugasan mengajar yang aktif di tahun ajaran {{ $ta->nama }}. Jadwal dibuat dari penugasan,
            jadi buat dulu di menu
            <a href="{{ route('penugasan-mengajar.create', ['ta' => $ta->id]) }}"
                class="font-semibold underline">Penugasan Mengajar</a>.
        </div>
    @elseif ($ruangList->isEmpty())
        <div class="max-w-3xl rounded-xl border border-amber-300 bg-amber-50 p-5 text-sm text-amber-800">
            Belum ada ruang aktif. Buat dulu di menu <a href="{{ route('ruang.create') }}"
                class="font-semibold underline">Ruang</a>.
        </div>
    @else
        <form method="POST" action="{{ $edit ? route('jadwal.update', $jadwal) : route('jadwal.store') }}"
            class="max-w-3xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm"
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

            <div class="space-y-5">
                @if ($edit)
                    @php $p = $jadwal->penugasan; @endphp
                    <div class="rounded-lg bg-slate-50 px-4 py-3 text-sm">
                        <p class="font-medium text-slate-900">{{ $p->mataPelajaran->nama }} &middot; kelas
                            {{ $p->kelas->nama }}</p>
                        <p class="text-slate-600">{{ $p->guru->nama_lengkap }} &middot; {{ $ta->nama }}</p>
                        <p class="mt-1 text-xs text-slate-500">Guru, mata pelajaran, dan kelas tidak bisa diganti. Untuk
                            menggantinya, hapus slot ini lalu buat yang baru.</p>
                    </div>
                @else
                    <div>
                        <label for="kelas_filter" class="block text-sm font-medium text-slate-700">Kelas</label>
                        <select id="kelas_filter" name="kelas_filter" x-model="kelas"
                            class="mt-1.5 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">Pilih kelas</option>
                            @foreach ($kelasList as $k)
                                <option value="{{ $k->id }}">{{ $k->nama }} (tingkat {{ $k->tingkat }})
                                </option>
                            @endforeach
                        </select>
                        <p class="mt-1 text-xs text-slate-500">Hanya kelas yang sudah punya penugasan mengajar di tahun
                            ajaran {{ $ta->nama }}.</p>
                    </div>

                    <div>
                        <label for="penugasan_id" class="block text-sm font-medium text-slate-700">Mata pelajaran dan
                            guru</label>
                        <select id="penugasan_id" name="penugasan_id" required
                            class="mt-1.5 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">Pilih mata pelajaran dan guru</option>
                            <template x-for="p in tampil" :key="p.id">
                                <option :value="p.id" x-text="p.label" :selected="String(p.id) === oldPen">
                                </option>
                            </template>
                        </select>
                        @error('penugasan_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                @endif

                <div class="grid gap-5 sm:grid-cols-3">
                    <div>
                        <label for="hari" class="block text-sm font-medium text-slate-700">Hari</label>
                        <select id="hari" name="hari" required
                            class="mt-1.5 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">Pilih hari</option>
                            @foreach (\App\Enums\Hari::cases() as $h)
                                <option value="{{ $h->value }}" @selected(old('hari', $jadwal?->hari?->value) === $h->value)>{{ $h->label() }}
                                </option>
                            @endforeach
                        </select>
                        @error('hari')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="jam_mulai" class="block text-sm font-medium text-slate-700">Jam mulai</label>
                        <input id="jam_mulai" name="jam_mulai" type="time" required
                            value="{{ old('jam_mulai', $jadwal ? substr($jadwal->jam_mulai, 0, 5) : '') }}"
                            class="mt-1.5 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @error('jam_mulai')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="jam_selesai" class="block text-sm font-medium text-slate-700">Jam selesai</label>
                        <input id="jam_selesai" name="jam_selesai" type="time" required
                            value="{{ old('jam_selesai', $jadwal ? substr($jadwal->jam_selesai, 0, 5) : '') }}"
                            class="mt-1.5 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @error('jam_selesai')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="ruang_id" class="block text-sm font-medium text-slate-700">Ruang</label>
                    <select id="ruang_id" name="ruang_id" required
                        class="mt-1.5 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">Pilih ruang</option>
                        @foreach ($ruangList as $r)
                            <option value="{{ $r->id }}" @selected((string) old('ruang_id', $jadwal?->ruang_id) === (string) $r->id)>
                                {{ $r->nama_kode }}{{ $r->gedung ? ' (' . $r->gedung . ')' : '' }}{{ $r->is_active ? '' : ' - nonaktif' }}
                            </option>
                        @endforeach
                    </select>
                    @error('ruang_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <ul class="mt-5 list-inside list-disc space-y-1 rounded-lg bg-slate-50 px-4 py-3 text-xs text-slate-600">
                <li>Sistem memeriksa bentrokan guru (termasuk di unit lain), ruang, dan kelas. Slot yang bentrok tidak
                    bisa disimpan.</li>
                <li>Jam beruntun boleh: jam selesai 08:30 dan jam mulai 08:30 tidak dianggap bentrok.</li>
                <li>Satu mata pelajaran boleh punya beberapa slot per minggu (misalnya dua hari berbeda).</li>
            </ul>

            <div class="mt-6 flex flex-wrap items-center gap-3">
                <button type="submit"
                    class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">
                    {{ $edit ? 'Simpan perubahan' : 'Simpan' }}
                </button>
                @unless ($edit)
                    <button type="submit" name="lagi" value="1"
                        class="rounded-lg border border-indigo-600 px-5 py-2.5 text-sm font-semibold text-indigo-600 hover:bg-indigo-50">
                        Simpan dan tambah lagi
                    </button>
                @endunless
                <a href="{{ route('jadwal.index', ['ta' => $ta?->id]) }}"
                    class="text-sm font-medium text-slate-500 hover:text-slate-700">Batal</a>
            </div>
        </form>
    @endif

    @include('jadwal._konflik')
</x-app-layout>
