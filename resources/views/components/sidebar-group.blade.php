@props(['label', 'icon', 'items'])

@php
    $aktif = collect($items)->contains('aktif', true);
@endphp

<details class="group" @if ($aktif) open @endif>
    <summary
        class="flex min-h-[44px] cursor-pointer list-none items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-colors [&::-webkit-details-marker]:hidden {{ $aktif ? 'text-primary-800' : 'text-ink-soft hover:bg-primary-50 hover:text-ink' }}">
        <x-dynamic-component :component="'heroicon-o-' . $icon" class="h-5 w-5 flex-none" />
        <span class="flex-1">{{ $label }}</span>
        <x-heroicon-o-chevron-down aria-hidden="true"
            class="h-4 w-4 flex-none transition-transform group-open:rotate-180" />
    </summary>

    <ul class="ml-[22px] mt-1 space-y-1 border-l border-line pl-3">
        @foreach ($items as $c)
            <li>
                <a href="{{ $c['url'] }}" @if ($c['aktif']) aria-current="page" @endif
                    class="flex min-h-[44px] items-center rounded-xl px-3 text-sm font-medium transition-colors {{ $c['aktif'] ? 'bg-primary-100 text-primary-800' : 'text-ink-soft hover:bg-primary-50 hover:text-ink' }}">
                    {{ $c['label'] }}
                </a>
            </li>
        @endforeach
    </ul>
</details>
