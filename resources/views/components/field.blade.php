@props(['name', 'label', 'hint' => null, 'optional' => false])

<div {{ $attributes }}>
    <label for="{{ $name }}" class="block text-sm font-medium text-ink">
        {{ $label }}
        @if ($optional)
            <span class="font-normal text-ink-muted">(opsional)</span>
        @endif
    </label>

    <div class="mt-1.5">{{ $slot }}</div>

    @if ($hint)
        <p id="{{ $name }}-hint" class="mt-1.5 text-xs text-ink-soft">{{ $hint }}</p>
    @endif

    @error($name)
        <p id="{{ $name }}-error" class="mt-1.5 text-sm text-red-700">{{ $message }}</p>
    @enderror
</div>
