@props([
    'variant' => 'primary',
    'size' => 'md',
    'href' => null,
    'type' => 'button',
])

@php
    $tema =
        [
            'primary' =>
                'bg-primary-800 text-white hover:bg-primary-900 disabled:bg-canvas disabled:text-ink-soft disabled:ring-1 disabled:ring-inset disabled:ring-line disabled:hover:bg-canvas',
            'secondary' =>
                'border border-primary-500 bg-white text-primary-800 hover:bg-primary-50 disabled:border-line disabled:text-ink-soft disabled:hover:bg-white',
            'danger' =>
                'bg-red-700 text-white hover:bg-red-800 disabled:bg-canvas disabled:text-ink-soft disabled:ring-1 disabled:ring-inset disabled:ring-line disabled:hover:bg-canvas',
            'ghost' => 'text-ink-soft hover:bg-primary-50 hover:text-ink',
            'ghost-warning' => 'text-amber-800 hover:bg-amber-50',
            'ghost-success' => 'text-emerald-700 hover:bg-emerald-50',
            'ghost-danger' => 'text-red-700 hover:bg-red-50',
        ][$variant] ?? '';

    $ukuran =
        [
            'md' => 'min-h-[44px] px-5 py-2.5 text-sm',
            'sm' => 'min-h-[36px] px-3 py-1.5 text-sm [@media(pointer:coarse)]:min-h-[44px]',
        ][$size] ?? '';

    $kelas = "inline-flex items-center justify-center gap-2 rounded-xl font-semibold transition-colors disabled:cursor-not-allowed {$tema} {$ukuran}";
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $kelas]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $kelas]) }}>{{ $slot }}</button>
@endif
