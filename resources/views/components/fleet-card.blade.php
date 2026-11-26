@props(['motorbike'])

@php
    $whatsappNumber = config('services.whatsapp.number', '6281234567890');
    $whatsappMessage = "Halo, saya ingin menyewa {$motorbike['name']} untuk satu hari. Apakah tersedia?";
    $categoryLabel = \App\RentalFleet::categoryLabel($motorbike['category']);
@endphp

<article {{ $attributes->merge(['class' => 'group flex h-full flex-col overflow-hidden rounded-lg border border-hairline bg-surface-card transition-shadow duration-200 hover:shadow-md']) }}>
    <div class="aspect-[4/3] w-full overflow-hidden bg-surface-soft">
        <img src="{{ asset($motorbike['image']) }}" alt="{{ $motorbike['name'] }} rental motorbike" width="800"
            height="600" loading="lazy" decoding="async"
            class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-[1.03]">
    </div>

    <div class="flex flex-1 flex-col p-5">
        <p class="text-[11px] font-semibold uppercase tracking-[0.12em] text-muted">
            {{ $categoryLabel }} <span aria-hidden="true">&middot;</span> {{ $motorbike['engineCc'] }} cc
            <span aria-hidden="true">&middot;</span> {{ $motorbike['transmission'] }}
        </p>

        <h3 class="mt-2 font-primary text-lg font-semibold leading-snug text-ink">
            <a href="{{ route('rental.show', ['slug' => $motorbike['slug']]) }}"
                class="transition-colors duration-200 hover:text-primary focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                {{ $motorbike['name'] }}
            </a>
        </h3>

        <p class="mt-2 line-clamp-2 text-sm leading-6 text-body">
            {{ $motorbike['description'] }}
        </p>

        <div class="mt-auto pt-5">
            <div class="flex items-baseline justify-between gap-2 border-t border-hairline-soft pt-4">
                <span class="text-xs text-muted">Tarif harian</span>
                <span class="text-base font-bold text-ink">
                    IDR {{ number_format($motorbike['dailyRate']) }}
                    <span class="text-xs font-normal text-muted">/day</span>
                </span>
            </div>

            <a href="https://wa.me/{{ $whatsappNumber }}?text={{ rawurlencode($whatsappMessage) }}" target="_blank"
                rel="noopener noreferrer"
                class="mt-4 inline-flex w-full items-center justify-center rounded-md bg-primary px-4 py-2.5 text-sm font-semibold text-on-primary transition-colors duration-200 hover:bg-primary-active focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                Sewa via WhatsApp
            </a>
        </div>
    </div>
</article>
