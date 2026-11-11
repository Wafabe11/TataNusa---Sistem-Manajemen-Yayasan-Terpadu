@props(['variant' => 'neutral'])

@php
    $tema =
        [
            'success' => 'bg-emerald-100 text-emerald-800',
            'warning' => 'bg-amber-100 text-amber-900',
            'danger' => 'bg-red-100 text-red-800',
            'info' => 'bg-sky-100 text-sky-800',
            'neutral' => 'bg-line text-ink-soft',
        ][$variant] ?? 'bg-line text-ink-soft';
@endphp

<span
    {{ $attributes->class("inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium {$tema}") }}>{{ $slot }}</span>
