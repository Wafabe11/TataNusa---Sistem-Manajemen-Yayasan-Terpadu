<x-app-layout>
    <x-slot name="header">Unit Pendidikan</x-slot>

    @if (session('status'))
        <div role="status" class="mb-4 rounded-xl bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('status') }}</div>
    @endif

    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <form method="GET" action="{{ route('unit-pendidikan.index') }}">
            <select name="jenjang" onchange="this.form.submit()"
                    class="rounded-lg border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="">Semua jenjang</option>
                @foreach ($jenjangs as $j)
                    <option value="{{ $j->value }}" @selected(request('jenjang') === $j->value)>{{ $j->label() }}</option>
                @endforeach
            </select>
        </form>

        <a href="{{ route('unit-pendidikan.create') }}"
           class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
            <x-heroicon-o-plus class="h-4 w-4" /> Tambah unit
        </a>
    </div>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-left text-slate-500">
                    <tr>
                        <th class="px-5 py-3 font-medium">Nama</th>
                        <th class="px-5 py-3 font-medium">Jenjang</th>
                        <th class="px-5 py-3 font-medium">Alamat</th>
                        <th class="px-5 py-3 font-medium">Status</th>
                        <th class="px-5 py-3 text-right font-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($units as $u)
                        <tr class="{{ $u->is_active ? '' : 'bg-slate-50 text-slate-400' }}">
                            <td class="px-5 py-3 font-medium {{ $u->is_active ? 'text-slate-900' : '' }}">{{ $u->nama }}</td>
                            <td class="px-5 py-3">{{ $u->jenjang->label() }}</td>
                            <td class="px-5 py-3">{{ $u->alamat ?: '-' }}</td>
                            <td class="px-5 py-3">
                                @if ($u->is_active)
                                    <span class="rounded-full bg-green-100 px-2.5 py-1 text-xs font-medium text-green-700">Aktif</span>
                                @else
                                    <span class="rounded-full bg-slate-200 px-2.5 py-1 text-xs font-medium text-slate-600">Nonaktif</span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-5 py-3 text-right">
                                <a href="{{ route('unit-pendidikan.edit', $u) }}" class="font-medium text-indigo-600 hover:text-indigo-800">Ubah</a>

                                <form method="POST" action="{{ route('unit-pendidikan.toggle', $u) }}" class="ml-3 inline"
                                      onsubmit="return confirm(@js(($u->is_active ? 'Nonaktifkan' : 'Aktifkan') . ' unit ' . $u->nama . '?'))">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="font-medium {{ $u->is_active ? 'text-amber-600 hover:text-amber-800' : 'text-green-600 hover:text-green-800' }}">
                                        {{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-slate-500">
                                Belum ada unit pendidikan. Klik "Tambah unit" untuk membuat yang pertama.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>