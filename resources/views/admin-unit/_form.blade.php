@php
    $admin = $admin ?? null;
    $takenUnitIds = $takenUnitIds ?? [];
@endphp

<div class="space-y-5">
    <x-field name="name" label="Nama lengkap">
        <x-input name="name" :value="$admin?->name" required maxlength="255" />
    </x-field>

    <x-field name="username" label="Username"
        hint="Dipakai untuk login. Minimal 5 karakter, diawali huruf kapital, hanya huruf dan angka, dan harus memuat angka. Harus unik di seluruh yayasan.">
        <x-input name="username" :value="$admin?->username" required maxlength="100" placeholder="contoh: Budi123"
            autocomplete="off" />
    </x-field>

    <x-field name="email" label="Email" hint="Disimpan sebagai identitas akun, bukan untuk login.">
        <x-input name="email" type="email" :value="$admin?->email" required maxlength="255" />
    </x-field>

    <x-field name="unit_id" label="Unit yang dikelola">
        <x-select name="unit_id" required>
            <option value="">Pilih unit</option>
            @foreach ($units as $u)
                @php $taken = in_array($u->id, $takenUnitIds); @endphp
                <option value="{{ $u->id }}" @selected((string) old('unit_id', $admin?->unit_id) === (string) $u->id) @disabled($taken)>
                    {{ $u->nama }}
                    ({{ $u->jenjang->label() }}){{ $u->is_active ? '' : ' - nonaktif' }}{{ $taken ? ' - sudah punya admin' : '' }}
                </option>
            @endforeach
        </x-select>
    </x-field>
</div>
