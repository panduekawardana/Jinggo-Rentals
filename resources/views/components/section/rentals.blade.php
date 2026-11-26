@php
    $motorbikes = \App\RentalFleet::motorbikes();
@endphp

<section id="rentals" class="w-full py-10 sm:py-14 lg:py-20">
    <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 md:px-10 lg:px-16">
        <div class="mb-8 flex flex-col gap-3 sm:mb-10">
            <span class="text-[11px] font-semibold uppercase tracking-[0.18em] text-surface-dark-elevated/80">
                Ready Fleet
            </span>
            <h2 class="max-w-2xl text-3xl font-bold  font-primary leading-tight tracking-[-0.025em] text-[#10243A] sm:text-4xl lg:text-[2.75rem]">
                Featured Rental Motorbikes
            </h2>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($motorbikes as $motorbike)
                <x-fleet-card :motorbike="$motorbike" />
            @endforeach
        </div>
    </div>
</section>
