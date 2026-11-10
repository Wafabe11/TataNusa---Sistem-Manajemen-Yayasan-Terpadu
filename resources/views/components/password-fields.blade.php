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

    <x-field name="password" :label="$label">
        <div class="relative">
            <x-input name="password" type="password" ::type="show ? 'text' : 'password'" x-model="pw" required autocomplete="new-password"
                class="pr-12" />
            <button type="button" @click="show = !show"
                class="absolute inset-y-0 right-0 flex min-w-[44px] items-center justify-center rounded-xl text-ink-soft hover:text-ink"
                :aria-label="show ? 'Sembunyikan password' : 'Tampilkan password'" :aria-pressed="show">
                <x-heroicon-o-eye x-show="!show" class="h-5 w-5" />
                <x-heroicon-o-eye-slash x-show="show" x-cloak class="h-5 w-5" />
            </button>
        </div>
    </x-field>

    <x-field name="password_confirmation" label="Ulangi password baru">
        <x-input name="password_confirmation" type="password" ::type="show ? 'text' : 'password'" x-model="pw2" required
            autocomplete="new-password" />
    </x-field>

    <ul class="space-y-1 text-sm" aria-live="polite">
        <li :class="okLen ? 'text-emerald-700' : 'text-ink-soft'"><span x-text="okLen ? '✓' : '○'"></span> Minimal
            {{ \App\Rules\PasswordPolicy::MIN_LENGTH }} karakter</li>
        <li :class="okMix ? 'text-emerald-700' : 'text-ink-soft'"><span x-text="okMix ? '✓' : '○'"></span> Mengandung
            huruf dan angka</li>
        <li :class="okMatch ? 'text-emerald-700' : 'text-ink-soft'"><span x-text="okMatch ? '✓' : '○'"></span>
            Konfirmasi password sama</li>
    </ul>

    {{ $slot }}
</div>
