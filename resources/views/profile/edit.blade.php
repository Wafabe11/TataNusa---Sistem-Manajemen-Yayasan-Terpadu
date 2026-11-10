<x-app-layout>
    <x-slot name="header">Profil</x-slot>

    @php
        $roleLabel =
            [
                'SUPER_ADMIN' => 'Super Admin',
                'ADMIN_UNIT' => 'Admin Unit',
                'GURU' => 'Guru / Dosen',
            ][$user->role] ?? 'Pengguna';
    @endphp

    <div class="max-w-2xl space-y-6">
        <x-flash />

        <x-card>
            <h2 class="font-semibold text-ink">Informasi akun</h2>

            <dl class="mt-4 divide-y divide-line text-sm">
                <div class="flex justify-between gap-4 py-3">
                    <dt class="text-ink-soft">Nama</dt>
                    <dd class="text-right font-medium text-ink">{{ $user->name }}</dd>
                </div>
                <div class="flex justify-between gap-4 py-3">
                    <dt class="text-ink-soft">Username</dt>
                    <dd class="text-right font-medium text-ink">{{ $user->username }}</dd>
                </div>
                <div class="flex justify-between gap-4 py-3">
                    <dt class="text-ink-soft">Email</dt>
                    <dd class="break-all text-right font-medium text-ink">{{ $user->email }}</dd>
                </div>
                <div class="flex justify-between gap-4 py-3">
                    <dt class="text-ink-soft">Peran</dt>
                    <dd class="text-right font-medium text-ink">{{ $roleLabel }}</dd>
                </div>
            </dl>

            <p class="mt-4 text-xs text-ink-soft">Untuk mengubah nama, username, atau email, hubungi admin unit atau
                administrator yayasan.</p>
        </x-card>

        <x-card>
            <h2 class="font-semibold text-ink">Ganti password</h2>

            <form method="POST" action="{{ route('profile.password') }}" class="mt-4 space-y-4">
                @csrf
                @method('PUT')

                <x-field name="current_password" label="Password saat ini">
                    <x-input name="current_password" type="password" required autocomplete="current-password" />
                </x-field>

                <x-password-fields>
                    <x-btn type="submit" ::disabled="!ok">Simpan password baru</x-btn>
                </x-password-fields>
            </form>
        </x-card>
    </div>
</x-app-layout>
