@props(['name', 'type' => 'text', 'value' => null])

<input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}"
    @if ($type !== 'password') value="{{ old($name, $value) }}" @endif
    @if ($errors->has($name)) aria-invalid="true" aria-describedby="{{ $name }}-error" @endif
    {{ $attributes->merge(['class' => 'block w-full rounded-xl border-primary-500 bg-white px-3.5 py-2.5 text-sm text-ink placeholder:text-ink-muted focus:border-primary-700 focus:ring-1 focus:ring-primary-700 disabled:bg-canvas disabled:text-ink-muted' . ($errors->has($name) ? ' !border-red-500' : '')]) }}>
