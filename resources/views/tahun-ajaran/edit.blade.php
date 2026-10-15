<x-app-layout>
    <x-slot name="header">Ubah Tahun Ajaran</x-slot>

    <form method="POST" action="{{ route('tahun-ajaran.update', $tahunAjaran) }}"
          class="max-w-2xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        @csrf
        @method('PUT')
        @include('tahun-ajaran._form', ['tahunAjaran' => $tahunAjaran])

        <div class="mt-6 flex items-center gap-3">
            <button type="submit" class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">Simpan perubahan</button>
            <a href="{{ route('tahun-ajaran.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-700">Batal</a>
        </div>
    </form>
</x-app-layout>