<x-app-layout>
    <x-slot name="header">Tambah Akun Admin Unit</x-slot>

    @if ($units->isEmpty())
        <div class="max-w-2xl rounded-xl border border-amber-300 bg-amber-50 p-5 text-sm text-amber-800">
            Belum ada unit pendidikan yang aktif. Buat unit terlebih dahulu di menu
            <a href="{{ route('unit-pendidikan.create') }}" class="font-semibold underline">Unit Pendidikan</a>.
        </div>
    @else
        <form method="POST" action="{{ route('admin-unit.store') }}"
              class="max-w-2xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            @csrf
            @include('admin-unit._form')

            <p class="mt-5 rounded-lg bg-slate-50 px-4 py-3 text-xs text-slate-600">
                Password sementara dibuat otomatis oleh sistem setelah Anda menyimpan, dan hanya ditampilkan satu kali.
                Pemilik akun wajib menggantinya saat pertama login.
            </p>

            <div class="mt-6 flex items-center gap-3">
                <button type="submit" class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">Buat akun</button>
                <a href="{{ route('admin-unit.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-700">Batal</a>
            </div>
        </form>
    @endif
</x-app-layout>