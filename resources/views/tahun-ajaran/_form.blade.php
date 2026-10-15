@php $tahunAjaran = $tahunAjaran ?? null; @endphp

<div class="space-y-5">
    <div>
        <label for="nama" class="block text-sm font-medium text-slate-700">Nama tahun ajaran</label>
        <input id="nama" name="nama" type="text" value="{{ old('nama', $tahunAjaran?->nama) }}" required maxlength="100"
               placeholder="contoh: 2026/2027 Ganjil"
               class="mt-1.5 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        @error('nama') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label for="tanggal_mulai" class="block text-sm font-medium text-slate-700">Tanggal mulai</label>
            <input id="tanggal_mulai" name="tanggal_mulai" type="date" required
                   value="{{ old('tanggal_mulai', $tahunAjaran?->tanggal_mulai?->format('Y-m-d')) }}"
                   class="mt-1.5 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            @error('tanggal_mulai') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="tanggal_selesai" class="block text-sm font-medium text-slate-700">Tanggal selesai</label>
            <input id="tanggal_selesai" name="tanggal_selesai" type="date" required
                   value="{{ old('tanggal_selesai', $tahunAjaran?->tanggal_selesai?->format('Y-m-d')) }}"
                   class="mt-1.5 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            @error('tanggal_selesai') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
    </div>
</div>