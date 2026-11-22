@props([
    'type' => 'button',
    'variant' => 'primary',
    'target' => null,
])

@php
    $colors = [
        'primary' => 'bg-primary hover:bg-primary text-white',
        'danger' => 'bg-red-600 hover:bg-red-700 text-white',
        'success' => 'bg-green-600 hover:bg-green-700 text-white',
    ];

    $style = $colors[$variant] ?? $colors['primary'];
@endphp

<button type="{{ $type }}"
    {{ $attributes->merge([
        'class' => "flex items-center justify-center px-4 py-1.5 rounded font-medium transition disabled:opacity-50 {$style}",
    ]) }}
    wire:loading.attr="disabled" @if ($target) wire:target='{{ $target }}' @endif>

    <span wire:loading.remove
        @if ($target) wire:target='{{ $target }}' @endif>
        {{ $slot }}
    </span>

    <span wire:loading @if ($target) wire:target='{{ $target }}' @endif>
        Memproses...
    </span>
</button>
