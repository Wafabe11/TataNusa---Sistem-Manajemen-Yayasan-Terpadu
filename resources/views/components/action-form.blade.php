@props([
    'action',
    'method' => 'POST',
    'confirmTitle' => null,
    'confirmMessage' => null,
    'confirmLabel' => 'Lanjutkan',
    'danger' => false,
    'typeToConfirm' => null,
])

<form method="POST" action="{{ $action }}" {{ $attributes->class('inline') }}
    @if ($confirmTitle) data-confirm
          data-confirm-title="{{ $confirmTitle }}"
          data-confirm-message="{{ $confirmMessage }}"
          data-confirm-label="{{ $confirmLabel }}"
          @if ($danger) data-confirm-danger="1" @endif
    @if ($typeToConfirm) data-confirm-type="{{ $typeToConfirm }}" @endif @endif>
    @csrf
    @if (strtoupper($method) !== 'POST')
        @method($method)
    @endif
    @if ($typeToConfirm)
        <input type="hidden" name="konfirmasi" value="">
    @endif
    {{ $slot }}
</form>
