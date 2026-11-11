<x-app-layout>
    <x-slot name="header">Ubah Tahun Ajaran</x-slot>

    <form method="POST" action="{{ route('tahun-ajaran.update', $tahunAjaran) }}" class="max-w-2xl">
        @csrf
        @method('PUT')
        <x-card>
            @include('tahun-ajaran._form', ['tahunAjaran' => $tahunAjaran])

            <div class="mt-6 flex flex-wrap items-center gap-3">
                <x-btn type="submit">Simpan perubahan</x-btn>
                <x-btn :href="route('tahun-ajaran.index')" variant="ghost">Batal</x-btn>
            </div>
        </x-card>
    </form>
</x-app-layout>
