@php
    $pesan =
        "Akun EduNexa Anda\n" .
        "Username: {$c['username']}\n" .
        "Password sementara: {$c['password']}\n" .
        'Masuk di: ' .
        config('app.url') .
        "/login\n" .
        'Anda akan diminta mengganti password saat pertama masuk.';
@endphp

<div x-data="{
    copied: false,
    text: @js($pesan),
    copy() {
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(this.text);
        } else {
            const t = document.createElement('textarea');
            t.value = this.text;
            document.body.appendChild(t);
            t.select();
            document.execCommand('copy');
            document.body.removeChild(t);
        }
        this.copied = true;
        setTimeout(() => this.copied = false, 2000);
    }
}" role="status"
    class="mb-6 rounded-2xl border border-amber-300 bg-amber-50 p-5 text-amber-900">
    <div class="flex items-start gap-3">
        <x-heroicon-o-exclamation-triangle class="mt-0.5 h-5 w-5 flex-none" />
        <div class="min-w-0 flex-1">
            <h2 class="font-semibold">{{ $c['title'] }}</h2>
            <p class="mt-1 text-sm">
                Password ini <strong>hanya ditampilkan sekali</strong>. Salin dan sampaikan langsung kepada pemilik
                akun.
                Kalau halaman dimuat ulang, password tidak bisa dilihat lagi. Gunakan "Reset password" untuk membuat
                yang baru.
            </p>

            <dl class="mt-4 grid gap-3 text-sm sm:grid-cols-2">
                <div>
                    <dt class="text-amber-800">Nama</dt>
                    <dd class="font-medium text-ink">{{ $c['name'] }}</dd>
                </div>
                <div>
                    <dt class="text-amber-800">Unit</dt>
                    <dd class="font-medium text-ink">{{ $c['unit'] }}</dd>
                </div>
                <div>
                    <dt class="text-amber-800">Username</dt>
                    <dd class="font-mono font-medium text-ink">{{ $c['username'] }}</dd>
                </div>
                <div>
                    <dt class="text-amber-800">Password sementara</dt>
                    <dd class="font-mono text-lg font-bold text-ink">{{ $c['password'] }}</dd>
                </div>
            </dl>

            <x-btn type="button" class="mt-4" @click="copy()">
                <x-heroicon-o-clipboard-document class="h-4 w-4" />
                <span x-text="copied ? 'Tersalin' : 'Salin pesan untuk WhatsApp'"></span>
            </x-btn>
            <span class="sr-only" aria-live="polite" x-text="copied ? 'Pesan tersalin' : ''"></span>
        </div>
    </div>
</div>
