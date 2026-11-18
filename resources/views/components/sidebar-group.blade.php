@props(['label', 'icon', 'items'])

@php
    $aktif = collect($items)->contains('aktif', true);
    $id = 'grup-' . \Illuminate\Support\Str::slug($label);
@endphp

<div x-data="{ buka: @js($aktif) }">
    <button type="button" @click="buka = ! buka" :aria-expanded="buka.toString()" aria-controls="{{ $id }}"
        class="flex min-h-[44px] w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left text-sm font-medium transition-colors {{ $aktif ? 'text-primary-800' : 'text-ink-soft hover:bg-primary-50 hover:text-ink' }}">
        <x-dynamic-component :component="'heroicon-o-' . $icon" class="h-5 w-5 flex-none" />
        <span class="flex-1">{{ $label }}</span>
        <span aria-hidden="true" class="flex-none transition-transform" :class="buka ? 'rotate-180' : ''">
            <x-heroicon-o-chevron-down class="h-4 w-4" />
        </span>
    </button>

    <ul id="{{ $id }}" x-show="buka" x-cloak class="ml-[22px] mt-1 space-y-1 border-l border-line pl-3">
        @foreach ($items as $c)
            <li>
                <a href="{{ $c['url'] }}" @if ($c['aktif']) aria-current="page" @endif
                    class="flex min-h-[44px] items-center rounded-xl px-3 text-sm font-medium transition-colors {{ $c['aktif'] ? 'bg-primary-100 text-primary-800' : 'text-ink-soft hover:bg-primary-50 hover:text-ink' }}">
                    {{ $c['label'] }}
                </a>
            </li>
        @endforeach
    </ul>
</div>
