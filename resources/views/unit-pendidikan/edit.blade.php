<x-app-layout>
    <x-slot name="header">Ubah Unit Pendidikan</x-slot>

    <form method="POST" action="{{ route('unit-pendidikan.update', $unit) }}"
          class="max-w-2xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        @csrf
        @method('PUT')
        @include('unit-pendidikan._form', ['unit' => $unit])

        <div class="mt-6 flex items-center gap-3">
            <button type="submit" class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">Simpan perubahan</button>
            <a href="{{ route('unit-pendidikan.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-700">Batal</a>
        </div>
    </form>
</x-app-layout>