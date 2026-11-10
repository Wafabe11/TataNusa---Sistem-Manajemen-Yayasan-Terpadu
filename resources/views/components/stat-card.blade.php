@props(['label', 'value', 'icon', 'color' => 'bg-primary-100 text-primary-800'])

<div {{ $attributes->class('flex items-center gap-4 rounded-2xl border border-line bg-white p-5 shadow-card') }}>
    <div class="flex h-12 w-12 flex-none items-center justify-center rounded-full {{ $color }}">
        <x-dynamic-component :component="'heroicon-o-' . $icon" class="h-6 w-6" />
    </div>
    <div class="min-w-0">
        <p class="text-sm text-ink-soft">{{ $label }}</p>
        <p class="text-2xl font-bold text-ink">{{ $value }}</p>
    </div>
</div>
