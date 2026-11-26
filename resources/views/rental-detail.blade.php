@php
    $whatsappNumber = config('services.whatsapp.number', '6281234567890');
    $whatsappMessage = "Halo, saya ingin menyewa {$motorbike['name']} untuk satu hari. Apakah tersedia?";
    $categoryLabel = \App\RentalFleet::categoryLabel($motorbike['category']);
@endphp

<x-layouts.app title="{{ $motorbike['name'] }} | Jinggo Rental">
    <section class="w-full bg-white py-10 sm:py-14 lg:py-16">
        <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 md:px-10 lg:px-16">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs text-[#8B8178]">
                <a href="{{ route('home') }}"
                    class="transition-colors duration-200 hover:text-primary-active focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                    Beranda
                </a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('rental') }}"
                    class="transition-colors duration-200 hover:text-primary-active focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                    Rental
                </a>
                <span aria-hidden="true">/</span>
                <span class="text-[#66594F]">{{ $motorbike['name'] }}</span>
            </nav>

            <div class="mt-8 grid gap-8 lg:grid-cols-2 lg:gap-12">
                <div class="overflow-hidden rounded-lg border border-[#E8E5E1] bg-[#F3F1EE]">
                    <img src="{{ asset($motorbike['image']) }}" alt="{{ $motorbike['name'] }} rental motorbike"
                        width="800" height="600" class="aspect-[4/3] w-full object-cover">
                </div>

                <div class="space-y-6">
                    <div class="space-y-3">
                        <span class="inline-flex rounded-xs bg-[#F3F1EE] px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.12em] text-[#66594F]">
                            {{ $categoryLabel }}
                        </span>
                        <h1 class="text-3xl font-bold font-primary leading-tight tracking-[-0.025em] text-[#10243A] sm:text-4xl">
                            {{ $motorbike['name'] }}
                        </h1>
                        <p class="text-sm leading-7 text-[#66594F] sm:text-base">
                            {{ $motorbike['description'] }}
                        </p>
                    </div>

                    <div class="rounded-lg border border-[#E8E5E1] bg-white p-5">
                        <p class="text-xs font-semibold uppercase tracking-[0.12em] text-[#8B8178]">
                            Tarif harian
                        </p>
                        <p class="mt-2 text-3xl font-bold text-[#10243A]">
                            IDR {{ number_format($motorbike['dailyRate']) }}
                            <span class="text-sm font-normal text-[#8B8178]">/day</span>
                        </p>

                        <div class="mt-5 flex flex-col gap-3 sm:flex-row">
                            <a href="https://wa.me/{{ $whatsappNumber }}?text={{ rawurlencode($whatsappMessage) }}"
                                target="_blank" rel="noopener noreferrer"
                                class="inline-flex items-center justify-center rounded-[3px] bg-primary px-5 py-3 text-sm font-semibold text-white transition-colors duration-200 hover:bg-primary-active focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                                Sewa via WhatsApp
                            </a>
                            <a href="{{ route('rental') }}"
                                class="inline-flex items-center justify-center rounded-[3px] border border-[#D8D3CE] bg-white px-5 py-3 text-sm font-semibold text-[#10243A] transition-colors duration-200 hover:border-[#BDB6AE] hover:bg-[#FAF9F8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#10243A]">
                                Lihat semua motor
                            </a>
                        </div>
                    </div>

                    <div>
                        <h2 class="text-lg font-semibold font-primary text-[#10243A]">
                            Spesifikasi &amp; yang disiapkan
                        </h2>
                        <dl class="mt-4 grid gap-x-6 gap-y-4 sm:grid-cols-2">
                            <div>
                                <dt class="text-xs uppercase tracking-[0.1em] text-[#8B8178]">Transmisi</dt>
                                <dd class="mt-1 text-sm font-medium text-[#10243A]">{{ $motorbike['transmission'] }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs uppercase tracking-[0.1em] text-[#8B8178]">Kapasitas mesin</dt>
                                <dd class="mt-1 text-sm font-medium text-[#10243A]">{{ $motorbike['engineCc'] }} cc</dd>
                            </div>
                            <div>
                                <dt class="text-xs uppercase tracking-[0.1em] text-[#8B8178]">Kategori</dt>
                                <dd class="mt-1 text-sm font-medium text-[#10243A]">{{ $categoryLabel }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs uppercase tracking-[0.1em] text-[#8B8178]">Tarif harian</dt>
                                <dd class="mt-1 text-sm font-medium text-[#10243A]">IDR {{ number_format($motorbike['dailyRate']) }}</dd>
                            </div>
                        </dl>

                        <ul class="mt-5 flex flex-wrap gap-2">
                            @foreach ($motorbike['features'] as $feature)
                                <li class="rounded-xs bg-[#F3F1EE] px-3 py-1.5 text-xs font-medium text-[#66594F]">
                                    {{ $feature }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>

            @if ($relatedMotorbikes !== [])
                <div class="mt-14 border-t border-[#E8E5E1] pt-10">
                    <h2 class="text-xl font-semibold font-primary text-[#10243A]">
                        Pilihan lain dari armada kami
                    </h2>
                    <div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($relatedMotorbikes as $relatedMotorbike)
                            <x-fleet-card :motorbike="$relatedMotorbike" />
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
</x-layouts.app>
