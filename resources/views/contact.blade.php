@php
    $whatsappNumber = config('services.whatsapp.number', '6281234567890');
    $googleMapsUrl = 'https://maps.app.goo.gl/Yw7pgxcpobDdY42Z9';
    $googleMapsEmbedUrl = 'https://www.google.com/maps/embed?origin=mfe&pb=!1m3!2m1!1s-8.887523,116.2762281!6i15';
@endphp

<x-layouts.app title="Kontak Jinggo Rental">
    <section class="w-full bg-white py-12 sm:py-16 lg:py-20">
        <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 md:px-10 lg:px-16">
            <div class="max-w-2xl space-y-4">
                <span class="text-[11px] font-semibold uppercase tracking-[0.18em] text-primary">
                    Hubungi Kami
                </span>
                <h1 class="text-3xl font-bold font-primary leading-tight tracking-[-0.025em] text-[#10243A] sm:text-4xl">
                    Kontak Jinggo Rental
                </h1>
                <p class="text-sm leading-7 text-[#66594F] sm:text-base">
                    Tanyakan ketersediaan motor, tarif harian, atau pengiriman ke akomodasi Anda. Tim kami siap
                    membantu melalui WhatsApp.
                </p>
            </div>

            <div class="mt-10 grid gap-8 lg:grid-cols-2 lg:gap-12">
                <div class="space-y-6">
                    <div class="rounded-lg border border-[#E8E5E1] bg-white p-6">
                        <h2 class="text-xs font-semibold uppercase tracking-[0.16em] text-[#8B8178]">WhatsApp</h2>
                        <p class="mt-2 text-lg font-semibold text-[#10243A]">+{{ $whatsappNumber }}</p>
                        <a href="https://wa.me/{{ $whatsappNumber }}" target="_blank" rel="noopener noreferrer"
                            class="mt-4 inline-flex items-center justify-center rounded-[3px] bg-primary px-5 py-2.5 text-sm font-semibold text-white transition-colors duration-200 hover:bg-primary-active focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                            Chat via WhatsApp
                        </a>
                    </div>

                    <div class="rounded-lg border border-[#E8E5E1] bg-white p-6">
                        <h2 class="text-xs font-semibold uppercase tracking-[0.16em] text-[#8B8178]">Lokasi</h2>
                        <p class="mt-2 text-base font-semibold text-[#10243A]">Kuta Lombok, Nusa Tenggara Barat</p>
                        <p class="mt-2 text-sm leading-6 text-[#66594F]">
                            Kami dapat mengantar motor ke hotel atau villa di sekitar Kuta setelah pemesanan dikonfirmasi.
                        </p>
                        <a href="{{ $googleMapsUrl }}" target="_blank" rel="noopener noreferrer"
                            class="mt-4 inline-flex text-sm font-medium text-primary transition-colors duration-200 hover:text-primary-active focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                            Buka di Google Maps
                        </a>
                    </div>
                </div>

                <div class="overflow-hidden rounded-lg border border-[#E8E5E1]">
                    <iframe class="h-80 w-full sm:h-full" src="{{ $googleMapsEmbedUrl }}"
                        title="Lokasi Jinggo Rental di Google Maps" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
