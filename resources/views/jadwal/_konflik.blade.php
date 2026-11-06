@if (session('konflik'))
    @php
        $grup = collect(session('konflik'))->groupBy('jenis');
        $judul = [
            'guru' => 'Guru sudah mengajar di jam ini',
            'ruang' => 'Ruang sudah dipakai di jam ini',
            'kelas' => 'Kelas sudah punya sesi di jam ini',
        ];
        $jam = fn($t) => substr($t, 0, 5);
    @endphp

    <div x-data="{ buka: true }" x-show="buka" x-cloak @keydown.escape.window="buka = false"
        class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4" role="dialog" aria-modal="true"
        aria-labelledby="judul-konflik">
        <div class="max-h-[85vh] w-full max-w-2xl overflow-y-auto rounded-2xl bg-white p-6 shadow-2xl">
            <div class="flex items-start gap-3">
                <x-heroicon-o-exclamation-triangle class="mt-0.5 h-6 w-6 flex-none text-red-600" />
                <div>
                    <h2 id="judul-konflik" class="text-lg font-bold text-slate-900">Jadwal bentrok, belum bisa disimpan
                    </h2>
                    <p class="mt-1 text-sm text-slate-600">Selesaikan konflik di bawah ini (ubah jam, hari, atau ruang),
                        lalu simpan lagi.</p>
                </div>
            </div>

            <div class="mt-5 space-y-5">
                @foreach (['guru', 'ruang', 'kelas'] as $jenis)
                    @if ($grup->has($jenis))
                        <div>
                            <h3 class="text-sm font-semibold text-red-700">{{ $judul[$jenis] }}</h3>
                            <ul class="mt-2 divide-y divide-slate-100 rounded-lg border border-slate-200 text-sm">
                                @foreach ($grup[$jenis] as $k)
                                    <li class="px-4 py-3">
                                        <p class="font-medium text-slate-900">
                                            {{ \App\Enums\Hari::from($k['hari'])->label() }},
                                            {{ $jam($k['jam_mulai']) }} - {{ $jam($k['jam_selesai']) }}
                                        </p>
                                        <p class="text-slate-600">
                                            {{ $k['mapel'] }} &middot; kelas {{ $k['kelas'] }} &middot;
                                            {{ $k['guru'] }}
                                        </p>
                                        <p class="text-xs text-slate-500">Unit {{ $k['unit'] }} &middot; ruang
                                            {{ $k['ruang'] }}</p>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                @endforeach
            </div>

            <button type="button" @click="buka = false"
                class="mt-6 rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">
                Perbaiki jadwal
            </button>
        </div>
    </div>
@endif
