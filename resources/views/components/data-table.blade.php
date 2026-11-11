@props(['caption' => null])

<x-card flush class="overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            @if ($caption)
                <caption class="sr-only">{{ $caption }}</caption>
            @endif
            <thead class="bg-primary-50 text-left text-ink-soft">
                <tr>{{ $head }}</tr>
            </thead>
            <tbody class="divide-y divide-line">
                {{ $slot }}
            </tbody>
        </table>
    </div>
</x-card>
