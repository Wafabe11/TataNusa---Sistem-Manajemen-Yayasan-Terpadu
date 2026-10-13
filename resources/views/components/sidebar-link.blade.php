@props(['href' => '#', 'icon', 'active' => false])

<a href="{{ $href }}" @class([
    'flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition',
    'bg-indigo-50 text-indigo-700' => $active,
    'text-slate-600 hover:bg-slate-100' => ! $active,
])>
    <x-dynamic-component :component="'heroicon-o-' . $icon" class="h-5 w-5" />
    {{ $slot }}
</a>