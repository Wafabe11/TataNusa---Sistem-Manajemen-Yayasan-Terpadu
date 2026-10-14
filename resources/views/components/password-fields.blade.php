@props(['label' => 'Password baru'])

<div x-data="{
        pw: '',
        pw2: '',
        show: false,
        get okLen() { return this.pw.length >= {{ \App\Rules\PasswordPolicy::MIN_LENGTH }}; },
        get okMix() { return /\p{L}/u.test(this.pw) && /\d/.test(this.pw); },
        get okMatch() { return this.pw.length > 0 && this.pw === this.pw2; },
        get ok() { return this.okLen && this.okMix && this.okMatch; }
     }" class="space-y-4">

    <div class="rounded-xl border border-gray-300 bg-white px-4 py-2 transition focus-within:border-violet-600 focus-within:ring-1 focus-within:ring-violet-600">
        <label for="password" class="block text-xs font-medium text-gray-500">{{ $label }}</label>
        <div class="flex items-center">
            <input id="password" name="password" x-model="pw" :type="show ? 'text' : 'password'"
                   required autocomplete="new-password"
                   class="mt-1 block w-full border-0 bg-transparent p-0 text-gray-900 outline-none focus:ring-0 sm:text-sm">
            <button type="button" @click="show = !show" class="ml-2 text-gray-400 hover:text-gray-600"
                    :aria-label="show ? 'Sembunyikan password' : 'Tampilkan password'">
                <x-heroicon-o-eye x-show="!show" class="h-5 w-5" />
                <x-heroicon-o-eye-slash x-show="show" x-cloak class="h-5 w-5" />
            </button>
        </div>
    </div>

    <div class="rounded-xl border border-gray-300 bg-white px-4 py-2 transition focus-within:border-violet-600 focus-within:ring-1 focus-within:ring-violet-600">
        <label for="password_confirmation" class="block text-xs font-medium text-gray-500">Ulangi password baru</label>
        <input id="password_confirmation" name="password_confirmation" x-model="pw2" :type="show ? 'text' : 'password'"
               required autocomplete="new-password"
               class="mt-1 block w-full border-0 bg-transparent p-0 text-gray-900 outline-none focus:ring-0 sm:text-sm">
    </div>

    <ul class="space-y-1 text-sm">
        <li :class="okLen ? 'text-green-600' : 'text-gray-400'"><span x-text="okLen ? '✓' : '○'"></span> Minimal {{ \App\Rules\PasswordPolicy::MIN_LENGTH }} karakter</li>
        <li :class="okMix ? 'text-green-600' : 'text-gray-400'"><span x-text="okMix ? '✓' : '○'"></span> Mengandung huruf dan angka</li>
        <li :class="okMatch ? 'text-green-600' : 'text-gray-400'"><span x-text="okMatch ? '✓' : '○'"></span> Konfirmasi password sama</li>
    </ul>

    @error('password')
        <div role="alert" class="rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700">{{ $message }}</div>
    @enderror

    {{ $slot }}
</div>