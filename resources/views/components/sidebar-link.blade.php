@props(['href' => null, 'icon', 'active' => false])

@if ($href)
    <a href="{{ $href }}" @if ($active) aria-current="page" @endif
        @class([
            'flex min-h-[44px] items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-colors',
            'bg-primary-100 text-primary-800' => $active,
            'text-ink-soft hover:bg-primary-50 hover:text-ink' => !$active,
        ])>
        <x-dynamic-component :component="'heroicon-o-' . $icon" class="h-5 w-5 flex-none" />
        <span>{{ $slot }}</span>
    </a>
@else
    {{-- TODO: jadikan tautan saat halamannya selesai dibangun --}}
    <span aria-disabled="true"
        class="flex min-h-[44px] cursor-not-allowed items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-ink-muted">
        <x-dynamic-component :component="'heroicon-o-' . $icon" class="h-5 w-5 flex-none" />
        <span>{{ $slot }}</span>
        <span
            class="ml-auto rounded-full border border-line bg-canvas px-2 py-0.5 text-[11px] font-medium text-ink-soft">Segera</span>
    </span>
@endif
