@props(['cols' => 1])

<tr>
    <td colspan="{{ $cols }}" class="px-5 py-10 text-center text-ink-soft">{{ $slot }}</td>
</tr>
