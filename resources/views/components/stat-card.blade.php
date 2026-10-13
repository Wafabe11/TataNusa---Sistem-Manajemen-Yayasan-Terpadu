@props(['label', 'value', 'icon', 'color' => 'bg-indigo-100 text-indigo-600'])

<div class="flex items-center gap-4 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
    <div class="flex h-12 w-12 items-center justify-center rounded-full {{ $color }}">
        <x-dynamic-component :component="'heroicon-o-' . $icon" class="h-6 w-6" />
    </div>
    <div>
        <p class="text-sm text-slate-500">{{ $label }}</p>
        <p class="text-2xl font-bold text-slate-900">{{ $value }}</p>
    </div>
</div>