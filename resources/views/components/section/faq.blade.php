@php
    $faqs = [
        [
            'question' => 'Do I need a license to rent a scooter?',
            'answer' => 'Yes. Please bring a valid driver’s license and an identity document when picking up the bike. International licenses are welcome.',
        ],
        [
            'question' => 'Is delivery available to my hotel or villa?',
            'answer' => 'Yes. We deliver scooters around Kuta Lombok and nearby areas. Share your accommodation details when booking and we will confirm the drop-off time.',
        ],
        [
            'question' => 'What is included in the daily rate?',
            'answer' => 'Each rental includes a helmet and basic riding essentials. Fuel is not included, so you can refill as needed during your trip.',
        ],
        [
            'question' => 'How long has Jinggo Rental been operating?',
            'answer' => 'Jinggo Rental is a locally run motorbike rental business in Kuta Lombok and has been serving travelers for around seven years.',
        ],
        [
            'question' => 'Can I book for more than one day?',
            'answer' => 'Yes. Let us know your dates when you book and we will confirm availability and the total rate.',
        ],
        [
            'question' => 'What should I do if the scooter has a problem?',
            'answer' => 'Contact us right away via WhatsApp. We will arrange assistance or a replacement as quickly as possible.',
        ],
    ];
@endphp

<section id="faq" class="w-full bg-white py-12 sm:py-16 lg:py-20">
    <div class="mx-auto w-full max-w-3xl px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <span class="text-[11px] font-semibold uppercase tracking-[0.18em]">
                FAQ
            </span>
            <h2 class="mt-3 text-3xl font-bold font-primary leading-tight tracking-[-0.025em] text-[#10243A] sm:text-4xl">
                Frequently Asked Questions
            </h2>
            <p class="mx-auto mt-4 max-w-xl text-sm leading-7 text-[#66594F] sm:text-base">
                A few things travelers usually ask before booking a scooter in Kuta Lombok.
            </p>
        </div>

        <div class="mt-10 border-t border-[#E8E5E1]">
            @foreach ($faqs as $faq)
                <details class="group border-b border-[#E8E5E1] transition-colors duration-200" @if ($loop->first) open @endif>
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 py-5 text-left text-[15px] font-semibold text-[#10243A] transition-colors duration-200 hover:text-primary-active marker:hidden [&::-webkit-details-marker]:hidden">
                        {{ $faq['question'] }}
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full transition-transform duration-200 group-open:rotate-45">
                            <svg class="h-4 w-4" viewBox="0 0 12 12" fill="none" aria-hidden="true">
                                <path d="M6 1v10M1 6h10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                            </svg>
                        </span>
                    </summary>
                    <p class="pb-5 pr-10 text-sm leading-7 text-[#66594F]">
                        {{ $faq['answer'] }}
                    </p>
                </details>
            @endforeach
        </div>
    </div>
</section>
