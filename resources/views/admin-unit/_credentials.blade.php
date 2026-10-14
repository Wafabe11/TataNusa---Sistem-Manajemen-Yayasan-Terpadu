@php
    $pesan = "Akun EduNexa Anda\n"
        . "Username: {$c['username']}\n"
        . "Password sementara: {$c['password']}\n"
        . "Masuk di: " . config('app.url') . "/login\n"
        . "Anda akan diminta mengganti password saat pertama masuk.";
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
     }"
     class="mb-6 rounded-xl border border-amber-300 bg-amber-50 p-5">
    <div class="flex items-start gap-3">
        <x-heroicon-o-exclamation-triangle class="mt-0.5 h-5 w-5 flex-none text-amber-600" />
        <div class="min-w-0 flex-1">
            <h2 class="font-semibold text-amber-900">{{ $c['title'] }}</h2>
            <p class="mt-1 text-sm text-amber-800">
                Password ini <strong>hanya ditampilkan sekali</strong>. Salin dan sampaikan langsung kepada pemilik akun.
                Kalau halaman dimuat ulang, password tidak bisa dilihat lagi. Gunakan "Reset password" untuk membuat yang baru.
            </p>

            <dl class="mt-4 grid gap-3 text-sm sm:grid-cols-2">
                <div><dt class="text-amber-700">Nama</dt><dd class="font-medium text-slate-900">{{ $c['name'] }}</dd></div>
                <div><dt class="text-amber-700">Unit</dt><dd class="font-medium text-slate-900">{{ $c['unit'] }}</dd></div>
                <div><dt class="text-amber-700">Username</dt><dd class="font-mono font-medium text-slate-900">{{ $c['username'] }}</dd></div>
                <div><dt class="text-amber-700">Password sementara</dt><dd class="font-mono text-lg font-bold text-slate-900">{{ $c['password'] }}</dd></div>
            </dl>

            <button type="button" @click="copy()"
                    class="mt-4 inline-flex items-center gap-2 rounded-lg bg-amber-600 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-700">
                <x-heroicon-o-clipboard-document class="h-4 w-4" />
                <span x-text="copied ? 'Tersalin!' : 'Salin pesan untuk WhatsApp'"></span>
            </button>
        </div>
    </div>
</div>