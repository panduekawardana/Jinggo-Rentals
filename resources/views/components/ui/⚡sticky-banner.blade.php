<?php

use Livewire\Component;

new class extends Component
{
    //
};

?>

@php
    $whatsappNumber = config('services.whatsapp.number', '6281234567890');
@endphp

<div class="bg-primary px-4 py-2 text-on-primary">
    <div class="mx-auto flex w-full max-w-7xl flex-col items-center justify-center gap-1 text-center sm:flex-row sm:gap-3 sm:text-left">
        <p class="text-xs text-on-primary/90 sm:text-sm">
            Sewa motor di Kuta Lombok &mdash; helm disiapkan, motor diantar ke hotel atau villa.
        </p>
        <a href="https://wa.me/{{ $whatsappNumber }}" target="_blank" rel="noopener noreferrer"
            class="shrink-0 text-xs font-semibold text-on-primary underline underline-offset-2 transition-colors duration-200 hover:text-on-primary/80 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-on-primary sm:text-sm">
            Chat WhatsApp
        </a>
    </div>
</div>
