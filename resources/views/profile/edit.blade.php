<x-app-layout>
    <x-slot name="header">Profil</x-slot>

    @php
        $roleLabel = [
            'SUPER_ADMIN' => 'Super Admin',
            'ADMIN_UNIT' => 'Admin Unit',
            'GURU' => 'Guru / Dosen',
        ][$user->role] ?? 'Pengguna';
    @endphp

    <div class="max-w-2xl space-y-6">
        @if (session('status'))
            <div role="status" class="rounded-xl bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('status') }}</div>
        @endif

        <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="font-semibold text-slate-900">Informasi akun</h2>
            <dl class="mt-4 divide-y divide-slate-100 text-sm">
                <div class="flex justify-between py-3"><dt class="text-slate-500">Nama</dt><dd class="font-medium text-slate-900">{{ $user->name }}</dd></div>
                <div class="flex justify-between py-3"><dt class="text-slate-500">Username</dt><dd class="font-medium text-slate-900">{{ $user->username }}</dd></div>
                <div class="flex justify-between py-3"><dt class="text-slate-500">Email</dt><dd class="font-medium text-slate-900">{{ $user->email }}</dd></div>
                <div class="flex justify-between py-3"><dt class="text-slate-500">Peran</dt><dd class="font-medium text-slate-900">{{ $roleLabel }}</dd></div>
            </dl>
            <p class="mt-4 text-xs text-slate-500">Untuk mengubah nama, username, atau email, hubungi admin unit atau administrator yayasan.</p>
        </section>

        <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="font-semibold text-slate-900">Ganti password</h2>

            <form method="POST" action="{{ route('profile.password') }}" class="mt-4 space-y-4">
                @csrf
                @method('PUT')

                <div class="rounded-xl border border-gray-300 bg-white px-4 py-2 transition focus-within:border-violet-600 focus-within:ring-1 focus-within:ring-violet-600">
                    <label for="current_password" class="block text-xs font-medium text-gray-500">Password saat ini</label>
                    <input id="current_password" name="current_password" type="password" required autocomplete="current-password"
                           class="mt-1 block w-full border-0 bg-transparent p-0 text-gray-900 outline-none focus:ring-0 sm:text-sm">
                </div>
                @error('current_password')
                    <div role="alert" class="rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700">{{ $message }}</div>
                @enderror

                <x-password-fields>
                    <button type="submit" :disabled="!ok"
                            class="rounded-full bg-violet-600 px-6 py-3 text-sm font-bold text-white shadow-sm transition-colors hover:bg-violet-700 focus:outline-none focus:ring-2 focus:ring-violet-500 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50">
                        Simpan password baru
                    </button>
                </x-password-fields>
            </form>
        </section>
    </div>
</x-app-layout>