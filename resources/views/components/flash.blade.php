@if (session('status'))
    <div role="status"
        class="mb-4 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
        <x-heroicon-o-check-circle class="mt-0.5 h-5 w-5 flex-none" />
        <p>{{ session('status') }}</p>
    </div>
@endif

@if (session('error'))
    <div role="alert"
        class="mb-4 flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
        <x-heroicon-o-exclamation-circle class="mt-0.5 h-5 w-5 flex-none" />
        <p>{{ session('error') }}</p>
    </div>
@endif
