@php $unit = $unit ?? null; @endphp

<div class="space-y-5">
    <div>
        <label for="nama" class="block text-sm font-medium text-slate-700">Nama unit</label>
        <input id="nama" name="nama" type="text" value="{{ old('nama', $unit?->nama) }}" required maxlength="255"
               placeholder="contoh: SD Negeri A"
               class="mt-1.5 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        @error('nama') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="jenjang" class="block text-sm font-medium text-slate-700">Jenjang</label>
        <select id="jenjang" name="jenjang" required
                class="mt-1.5 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            <option value="">Pilih jenjang</option>
            @foreach (\App\Enums\Jenjang::cases() as $j)
                <option value="{{ $j->value }}" @selected(old('jenjang', $unit?->jenjang?->value) === $j->value)>{{ $j->label() }}</option>
            @endforeach
        </select>
        @error('jenjang') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="alamat" class="block text-sm font-medium text-slate-700">Alamat <span class="font-normal text-slate-400">(opsional)</span></label>
        <textarea id="alamat" name="alamat" rows="3" maxlength="1000"
                  class="mt-1.5 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('alamat', $unit?->alamat) }}</textarea>
        @error('alamat') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
</div>