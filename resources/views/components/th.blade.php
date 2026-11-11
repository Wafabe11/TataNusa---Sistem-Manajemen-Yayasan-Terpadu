@props(['right' => false])

<th scope="col" {{ $attributes->class(['px-5 py-3 font-medium', 'text-right' => $right]) }}>{{ $slot }}</th>
