<x-app-layout>
    <x-slot name="header">Ajukan Penautan Guru</x-slot>

    <x-flash />

    <form method="POST" action="{{ route('penautan-guru.store') }}" class="max-w-2xl">
        @csrf

        <x-card>
            <x-alert variant="info" class="mb-5">
                Isi identitas guru yang sudah terdaftar di unit lain. Jangan membuat akun baru untuk guru yang sama.
                Makin lengkap keterangannya, makin mudah administrator yayasan mencocokkannya.
            </x-alert>

            <div class="space-y-5">
                <x-field name="nama_guru" label="Nama lengkap guru">
                    <x-input name="nama_guru" required maxlength="255" />
                </x-field>

                <x-field name="unit_asal_id" label="Unit asal" optional
                    hint="Unit tempat guru ini sudah terdaftar, bila Anda tahu.">
                    <x-select name="unit_asal_id">
                        <option value="">Tidak tahu</option>
                        @foreach ($unitLain as $u)
                            <option value="{{ $u->id }}" @selected((string) old('unit_asal_id') === (string) $u->id)>{{ $u->nama }}
                            </option>
                        @endforeach
                    </x-select>
                </x-field>

                <div class="grid gap-5 sm:grid-cols-2">
                    <x-field name="email" label="Email guru" optional>
                        <x-input name="email" type="email" maxlength="255" />
                    </x-field>

                    <x-field name="nip_nidn" label="NIP / NIDN" optional>
                        <x-input name="nip_nidn" maxlength="50" />
                    </x-field>
                </div>

                <x-field name="catatan" label="Catatan" optional
                    hint="Contoh: guru honorer yang juga mengajar di SMP A.">
                    <x-input name="catatan" maxlength="255" />
                </x-field>
            </div>

            <div class="mt-6 flex flex-wrap items-center gap-3">
                <x-btn type="submit">Kirim permintaan</x-btn>
                <x-btn :href="route('penautan-guru.index')" variant="ghost">Batal</x-btn>
            </div>
        </x-card>
    </form>
</x-app-layout>
