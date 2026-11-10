@props(['flush' => false])

<div {{ $attributes->class(['rounded-2xl border border-line bg-white shadow-card', 'p-5' => !$flush]) }}>
    {{ $slot }}</div>
