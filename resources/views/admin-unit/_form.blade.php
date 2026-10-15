@php
    $admin = $admin ?? null;
    $takenUnitIds = $takenUnitIds ?? [];
@endphp

<div class="space-y-5">
    <div>
        <label for="name" class="block text-sm font-medium text-slate-700">Nama lengkap</label>
        <input id="name" name="name" type="text" value="{{ old('name', $admin?->name) }}" required maxlength="255"
               class="mt-1.5 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="username" class="block text-sm font-medium text-slate-700">Username</label>
        <input id="username" name="username" type="text" value="{{ old('username', $admin?->username) }}" required maxlength="100"
               placeholder="contoh: Budi123" autocomplete="off"
               class="mt-1.5 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        <p class="mt-1 text-xs text-slate-500">Dipakai untuk login. Minimal 5 karakter, diawali huruf kapital, hanya huruf dan angka, dan harus memuat angka. Harus unik di seluruh yayasan.</p>
        @error('username') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="email" class="block text-sm font-medium text-slate-700">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email', $admin?->email) }}" required maxlength="255"
               class="mt-1.5 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        <p class="mt-1 text-xs text-slate-500">Disimpan sebagai identitas akun, bukan untuk login.</p>
        @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="unit_id" class="block text-sm font-medium text-slate-700">Unit yang dikelola</label>
        <select id="unit_id" name="unit_id" required
                class="mt-1.5 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            <option value="">Pilih unit</option>
            @foreach ($units as $u)
                @php $taken = in_array($u->id, $takenUnitIds); @endphp
                <option value="{{ $u->id }}"
                        @selected((string) old('unit_id', $admin?->unit_id) === (string) $u->id)
                        @disabled($taken)>
                    {{ $u->nama }} ({{ $u->jenjang->label() }}){{ $u->is_active ? '' : ' - nonaktif' }}{{ $taken ? ' - sudah punya admin' : '' }}
                </option>
            @endforeach
        </select>
        @error('unit_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
</div>