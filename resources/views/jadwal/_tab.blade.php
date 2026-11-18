@php $aktif = $aktif ?? 'daftar'; @endphp

<nav aria-label="Tampilan jadwal" class="mb-4 inline-flex flex-wrap rounded-xl border border-line bg-white p-1 text-sm">
    @foreach ([
        'daftar' => ['Daftar', route('jadwal.index', array_filter(['ta' => request('ta')]))],
        'tabel' => ['Tabel mingguan', route('jadwal.tabel', array_filter(['ta' => request('ta')]))],
        'khusus' => ['Jadwal khusus', route('jadwal-khusus.index')],
        'periode' => ['Periode', route('periode.index')],
    ] as $kunci => [$label, $url])
        <a href="{{ $url }}" @if ($aktif === $kunci) aria-current="page" @endif
            class="inline-flex min-h-[40px] items-center rounded-lg px-4 font-medium transition-colors {{ $aktif === $kunci ? 'bg-primary-800 text-white' : 'text-ink-soft hover:bg-primary-50 hover:text-ink' }}">
            {{ $label }}
        </a>
    @endforeach
</nav>
