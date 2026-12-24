<x-app-layout>
    <x-slot name="header">Kelola Guru</x-slot>

    <x-flash />


    @if (session('credentials'))
        @include('admin-unit._credentials', ['c' => session('credentials')])
    @endif

    <a href="{{ route('guru-yayasan.index') }}"
        class="mb-3 inline-flex min-h-[44px] items-center gap-1 text-sm font-medium text-primary-800 hover:underline">
        <x-heroicon-o-arrow-left class="h-4 w-4" /> Kembali ke daftar guru
    </a>

    <form method="POST" action="{{ route('guru-yayasan.update', $guru) }}" class="mb-6 max-w-2xl">
        @csrf
        @method('PUT')

        <x-card>
            <h2 class="mb-4 text-base font-semibold text-ink">Identitas</h2>

            <div class="space-y-5">
                <x-field name="nama_lengkap" label="Nama lengkap">
                    <x-input name="nama_lengkap" :value="$guru->nama_lengkap" required maxlength="255" />
                </x-field>

                <div class="grid gap-5 sm:grid-cols-2">
                    <x-field name="nip_nidn" label="NIP / NIDN" optional>
                        <x-input name="nip_nidn" :value="$guru->nip_nidn" maxlength="50" />
                    </x-field>

                    <x-field name="no_telepon" label="Nomor telepon" optional>
                        <x-input name="no_telepon" :value="$guru->no_telepon" maxlength="20" />
                    </x-field>
                </div>

                <x-field name="email" label="Email">
                    <x-input name="email" type="email" :value="$guru->email" required maxlength="255" />
                </x-field>

                <x-field name="username" label="Username"
                    hint="Dipakai untuk login. Minimal 5 karakter, diawali huruf kapital, huruf dan angka saja, wajib memuat angka.">
                    <x-input name="username" :value="$guru->user?->username" required maxlength="100" />
                </x-field>
            </div>

            <div class="mt-6 flex flex-wrap items-center gap-3">
                <x-btn type="submit">Simpan perubahan</x-btn>
                <x-btn :href="route('guru-yayasan.index')" variant="ghost">Kembali</x-btn>
            </div>
        </x-card>
    </form>

    <x-card class="mb-6 max-w-2xl">
        <h2 class="text-base font-semibold text-ink">Unit tertaut</h2>
        <p class="mb-3 mt-1 text-sm text-ink-soft">
            Status aktif diatur oleh Admin Unit masing-masing. Guru yang tertaut ke lebih dari satu unit hanya bisa
            diubah identitasnya di halaman ini.
        </p>

        <ul class="divide-y divide-line rounded-xl border border-line">
            @foreach ($guru->assignments as $a)
                <li class="flex flex-wrap items-center justify-between gap-2 px-4 py-3 text-sm">
                    <span class="font-medium text-ink">{{ $a->unit->nama }}</span>
                    <x-badge :variant="$a->is_active ? 'success' : 'neutral'">{{ $a->is_active ? 'Aktif' : 'Nonaktif' }}</x-badge>
                </li>
            @endforeach
        </ul>

        @if ($unitTersedia->isNotEmpty())
            <x-action-form :block="true" class="mt-5" :action="route('guru-yayasan.tautkan', $guru)" confirm-title="Tautkan ke unit?"
                :confirm-message="$guru->nama_lengkap .
                    ' ditautkan ke {nilai}. Tidak ada akun baru yang dibuat, dan Admin Unit tersebut bisa menugaskan serta menjadwalkannya.'" confirm-label="Tautkan" confirm-field="unit_id">
                <x-field name="unit_id" label="Tautkan langsung ke unit"
                    hint="Untuk kasus yang sudah jelas, tanpa menunggu permintaan. Tercatat sebagai penautan langsung.">
                    <x-select name="unit_id" required class="sm:w-80">
                        <option value="">Pilih unit</option>
                        @foreach ($unitTersedia as $u)
                            <option value="{{ $u->id }}">{{ $u->nama }}</option>
                        @endforeach
                    </x-select>
                </x-field>

                <x-btn type="submit" variant="secondary" class="mt-3">Tautkan ke unit</x-btn>
            </x-action-form>
        @endif
    </x-card>

    @if ($guru->user)
        <x-card class="max-w-2xl">
            <h2 class="text-base font-semibold text-ink">Reset password</h2>
            <p class="mb-3 mt-1 text-sm text-ink-soft">
                Membuat password sementara baru, menampilkannya satu kali, dan mengeluarkan sesi login guru ini.
            </p>

            <x-action-form method="POST" :action="route('guru-yayasan.reset', $guru)" confirm-title="Reset password?" :confirm-message="'Password ' .
                $guru->nama_lengkap .
                ' diganti dengan password sementara baru, dan guru wajib menggantinya saat login berikutnya.'"
                confirm-label="Reset password" :danger="true">
                <x-btn type="submit" variant="secondary">Reset password</x-btn>
            </x-action-form>
        </x-card>
    @endif
</x-app-layout>
