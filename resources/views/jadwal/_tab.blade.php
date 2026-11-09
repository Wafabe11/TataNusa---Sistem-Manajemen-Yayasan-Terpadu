@php $aktif = $aktif ?? 'daftar'; @endphp

<div class="mb-4 inline-flex rounded-lg border border-slate-200 bg-white p-1 text-sm">
    <a href="{{ route('jadwal.index', array_filter(['ta' => request('ta')])) }}"
        class="rounded-md px-4 py-1.5 font-medium {{ $aktif === 'daftar' ? 'bg-indigo-600 text-white' : 'text-slate-600 hover:bg-slate-100' }}">Daftar</a>
    <a href="{{ route('jadwal.tabel', array_filter(['ta' => request('ta')])) }}"
        class="rounded-md px-4 py-1.5 font-medium {{ $aktif === 'tabel' ? 'bg-indigo-600 text-white' : 'text-slate-600 hover:bg-slate-100' }}">Tabel
        mingguan</a>
</div>
