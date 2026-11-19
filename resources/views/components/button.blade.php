@props([
    'type' => 'button',
    'variant' => 'primary',
    'target' => null,
])

@php
    $colors = [
        'primary' => 'bg-blue-600 hover:bg-blue-700 text-white',
        'danger' => 'bg-red-600 hover:bg-red-700 text-white',
        'success' => 'bg-green-600 hover:bg-green-700 text-white',
    ];

    $style = $colors[$variant] ?? $colors['primary'];
@endphp

<button type="{{ $type }}"
    {{ $attributes->merge([
        'class' => "flex item-center px-4 py-2 rounded font-semibold transition disabled:opacity-50 {$style}",
    ]) }}
    wire:loading.attr="disabled" @if ($target) wire:target='{{ $target }}' @endif>

    <span wire:loading.remove
        @if ($target) wire:target='{{ $target }}' @endif>
        {{ $slot }}
    </span>

    <span wire:loading @if ($target) wire:target='{{ $target }}' @endif>
        Memproses...
    </span>
    <!-- Always remember that you are absolutely unique. Just like everyone else. - Margaret Mead -->
</button>
