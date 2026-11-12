@php $aktif = $aktif ?? 'daftar'; @endphp

<nav aria-label="Tampilan jadwal" class="mb-4 inline-flex rounded-xl border border-line bg-white p-1 text-sm">
    <a href="{{ route('jadwal.index', array_filter(['ta' => request('ta')])) }}"
        @if ($aktif === 'daftar') aria-current="page" @endif
        class="inline-flex min-h-[40px] items-center rounded-lg px-4 font-medium transition-colors {{ $aktif === 'daftar' ? 'bg-primary-800 text-white' : 'text-ink-soft hover:bg-primary-50 hover:text-ink' }}">
        Daftar
    </a>
    <a href="{{ route('jadwal.tabel', array_filter(['ta' => request('ta')])) }}"
        @if ($aktif === 'tabel') aria-current="page" @endif
        class="inline-flex min-h-[40px] items-center rounded-lg px-4 font-medium transition-colors {{ $aktif === 'tabel' ? 'bg-primary-800 text-white' : 'text-ink-soft hover:bg-primary-50 hover:text-ink' }}">
        Tabel mingguan
    </a>
</nav>
