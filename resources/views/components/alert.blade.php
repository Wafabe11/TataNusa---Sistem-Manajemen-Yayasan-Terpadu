@props(['variant' => 'warning'])

@php
    $tema = [
        'success' => ['border-emerald-200 bg-emerald-50 text-emerald-800', 'check-circle'],
        'warning' => ['border-amber-300 bg-amber-50 text-amber-900', 'exclamation-triangle'],
        'danger' => ['border-red-200 bg-red-50 text-red-800', 'exclamation-circle'],
        'info' => ['border-sky-200 bg-sky-50 text-sky-900', 'information-circle'],
    ][$variant] ?? ['border-line bg-white text-ink', 'information-circle'];
@endphp

<div role="{{ $variant === 'danger' ? 'alert' : 'status' }}"
    {{ $attributes->class("flex items-start gap-3 rounded-xl border px-4 py-3 text-sm {$tema[0]}") }}>
    <x-dynamic-component :component="'heroicon-o-' . $tema[1]" class="mt-0.5 h-5 w-5 flex-none" />
    <div class="min-w-0">{{ $slot }}</div>
</div>
