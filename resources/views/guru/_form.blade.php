@php $guru = $guru ?? null; @endphp

<div class="space-y-5">
    <div>
        <label for="nama_lengkap" class="block text-sm font-medium text-slate-700">Nama lengkap</label>
        <input id="nama_lengkap" name="nama_lengkap" type="text" value="{{ old('nama_lengkap', $guru?->nama_lengkap) }}" required maxlength="255"
               class="mt-1.5 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        @error('nama_lengkap') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="nip_nidn" class="block text-sm font-medium text-slate-700">NIP / NIDN <span class="font-normal text-slate-400">(opsional)</span></label>
        <input id="nip_nidn" name="nip_nidn" type="text" value="{{ old('nip_nidn', $guru?->nip_nidn) }}" maxlength="50"
               class="mt-1.5 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        @error('nip_nidn') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="email" class="block text-sm font-medium text-slate-700">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email', $guru?->email) }}" required maxlength="255"
               class="mt-1.5 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        <p class="mt-1 text-xs text-slate-500">Disimpan sebagai identitas akun, bukan untuk login.</p>
        @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="no_telepon" class="block text-sm font-medium text-slate-700">Nomor telepon <span class="font-normal text-slate-400">(opsional)</span></label>
        <input id="no_telepon" name="no_telepon" type="tel" value="{{ old('no_telepon', $guru?->no_telepon) }}" maxlength="20"
               class="mt-1.5 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        @error('no_telepon') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="username" class="block text-sm font-medium text-slate-700">Username</label>
        <input id="username" name="username" type="text" value="{{ old('username', $guru?->user?->username) }}" required maxlength="100"
               placeholder="contoh: Budi123" autocomplete="off"
               class="mt-1.5 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        <p class="mt-1 text-xs text-slate-500">Dipakai untuk login. Minimal 5 karakter, diawali huruf kapital, hanya huruf dan angka, dan harus memuat angka. Harus unik di seluruh yayasan.</p>
        @error('username') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
</div>