@php $unit = $unit ?? null; @endphp

<div class="space-y-5">
    <x-field name="nama" label="Nama unit">
        <x-input name="nama" :value="$unit?->nama" required maxlength="255" placeholder="contoh: SD Negeri A" />
    </x-field>

    <x-field name="jenjang" label="Jenjang">
        <x-select name="jenjang" required>
            <option value="">Pilih jenjang</option>
            @foreach (\App\Enums\Jenjang::cases() as $j)
                <option value="{{ $j->value }}" @selected(old('jenjang', $unit?->jenjang?->value) === $j->value)>{{ $j->label() }}</option>
            @endforeach
        </x-select>
    </x-field>

    <x-field name="alamat" label="Alamat" optional>
        <x-textarea name="alamat" :value="$unit?->alamat" rows="3" maxlength="1000" />
    </x-field>
</div>
