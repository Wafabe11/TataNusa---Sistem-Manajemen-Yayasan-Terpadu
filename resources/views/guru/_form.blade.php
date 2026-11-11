@php $guru = $guru ?? null; @endphp

<div class="space-y-5">
    <x-field name="nama_lengkap" label="Nama lengkap">
        <x-input name="nama_lengkap" :value="$guru?->nama_lengkap" required maxlength="255" />
    </x-field>

    <x-field name="nip_nidn" label="NIP / NIDN" optional>
        <x-input name="nip_nidn" :value="$guru?->nip_nidn" maxlength="50" />
    </x-field>

    <x-field name="email" label="Email" hint="Disimpan sebagai identitas akun, bukan untuk login.">
        <x-input name="email" type="email" :value="$guru?->email" required maxlength="255" />
    </x-field>

    <x-field name="no_telepon" label="Nomor telepon" optional>
        <x-input name="no_telepon" type="tel" :value="$guru?->no_telepon" maxlength="20" inputmode="tel" />
    </x-field>

    <x-field name="username" label="Username"
        hint="Dipakai untuk login. Minimal 5 karakter, diawali huruf kapital, hanya huruf dan angka, dan harus memuat angka. Harus unik di seluruh yayasan.">
        <x-input name="username" :value="$guru?->user?->username" required maxlength="100" placeholder="contoh: Budi123"
            autocomplete="off" />
    </x-field>
</div>
