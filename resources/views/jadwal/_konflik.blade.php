@if (session('konflik'))
    @php
        $grup = collect(session('konflik'))->groupBy('jenis');
        $judul = [
            'guru' => 'Guru sudah mengajar di jam ini',
            'ruang' => 'Ruang sudah dipakai di jam ini',
            'kelas' => 'Kelas sudah punya sesi di jam ini',
        ];
        $label = ['guru' => 'Guru', 'ruang' => 'Ruang', 'kelas' => 'Kelas'];
        $jam = fn($t) => substr($t, 0, 5);
    @endphp

    <div x-data="{
        buka: true,
        tutup() {
            if (!this.buka) { return; }
            this.buka = false;
            this.$nextTick(() => {
                const t = document.getElementById('jam_mulai');
                if (t) { t.focus(); }
            });
        },
        jebak(e) {
            const el = [...this.$refs.dialog.querySelectorAll('button:not([disabled])')].filter(x => x.offsetParent !== null);
            if (!el.length) { return; }
            const awal = el[0];
            const akhir = el[el.length - 1];
            if (e.shiftKey && document.activeElement === awal) { e.preventDefault();
                akhir.focus(); } else if (!e.shiftKey && document.activeElement === akhir) { e.preventDefault();
                awal.focus(); }
        }
    }" x-init="$nextTick(() => $refs.tutup.focus())" x-show="buka" x-cloak @keydown.escape.window="tutup()"
        @click.self="tutup()" class="fixed inset-0 z-[70] flex items-end justify-center bg-ink/50 p-4 sm:items-center">

        <div x-ref="dialog" role="dialog" aria-modal="true" aria-labelledby="judul-konflik" aria-describedby="isi-konflik"
            @keydown.tab="jebak($event)"
            class="max-h-[85vh] w-full max-w-2xl overflow-y-auto rounded-2xl border border-line bg-white p-6 shadow-2xl">

            <div class="flex items-start gap-3">
                <x-heroicon-o-exclamation-triangle class="mt-0.5 h-6 w-6 flex-none text-red-700" />
                <div>
                    <h2 id="judul-konflik" class="text-lg font-bold text-ink">Jadwal bentrok, belum bisa disimpan</h2>
                    <p id="isi-konflik" class="mt-1 text-sm text-ink-soft">
                        Selesaikan konflik di bawah ini (ubah jam, hari, tanggal, atau ruang), lalu simpan lagi.
                    </p>
                </div>
            </div>

            <div class="mt-5 space-y-5">
                @foreach (['guru', 'ruang', 'kelas'] as $jenis)
                    @if ($grup->has($jenis))
                        <section>
                            <h3 class="flex items-center gap-2 text-sm font-semibold text-ink">
                                <x-badge variant="danger">{{ $label[$jenis] }}</x-badge>
                                {{ $judul[$jenis] }}
                            </h3>
                            <ul class="mt-2 divide-y divide-line rounded-xl border border-line text-sm">
                                @foreach ($grup[$jenis] as $k)
                                    <li class="px-4 py-3">
                                        <p class="font-medium text-ink">
                                            @if ($k['tanggal'])
                                                {{ \App\Enums\Hari::from($k['hari'])->label() }},
                                                {{ \Carbon\Carbon::parse($k['tanggal'])->translatedFormat('d M Y') }},
                                            @else
                                                {{ \App\Enums\Hari::from($k['hari'])->label() }} (tiap minggu),
                                            @endif
                                            {{ $jam($k['jam_mulai']) }} - {{ $jam($k['jam_selesai']) }}
                                            @if ($k['sumber'] === 'khusus')
                                                <x-badge variant="info" class="ml-1">Jadwal khusus</x-badge>
                                            @endif
                                        </p>
                                        <p class="text-ink-soft">{{ $k['mapel'] }} &middot; kelas {{ $k['kelas'] }}
                                            &middot; {{ $k['guru'] }}</p>
                                        <p class="text-xs text-ink-soft">
                                            Unit {{ $k['unit'] }} &middot; ruang {{ $k['ruang'] }}
                                            @if ($k['keterangan'])
                                                &middot; {{ $k['keterangan'] }}
                                            @endif
                                        </p>
                                    </li>
                                @endforeach
                            </ul>
                        </section>
                    @endif
                @endforeach
            </div>

            <div class="mt-6 flex justify-end">
                <x-btn x-ref="tutup" @click="tutup()">Perbaiki jadwal</x-btn>
            </div>
        </div>
    </div>
@endif
