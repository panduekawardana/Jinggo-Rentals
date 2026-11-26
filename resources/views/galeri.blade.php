<x-layouts.app title="Galeri Jinggo Rental">
    @php
        $gallery = [
            ['image' => 'images/rentals/scoopy.webp', 'caption' => 'Honda Scoopy untuk perjalanan ringan di sekitar Kuta.'],
            ['image' => 'images/rentals/vario.webp', 'caption' => 'Honda Vario 125, pilihan harian yang praktis.'],
            ['image' => 'images/rentals/pcx.webp', 'caption' => 'Honda PCX 160 untuk perjalanan lebih jauh.'],
            ['image' => 'images/rentals/pcx-card.webp', 'caption' => 'Armada PCX siap digunakan setelah perawatan rutin.'],
            ['image' => 'images/rentals/nmax.webp', 'caption' => 'Yamaha NMAX dengan ruang penyimpanan luas.'],
            ['image' => 'images/review.webp', 'caption' => 'Cerita pelanggan yang sudah menjelajah Lombok bersama kami.'],
        ];
    @endphp

    <section class="w-full bg-white py-12 sm:py-16 lg:py-20">
        <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 md:px-10 lg:px-16">
            <div class="max-w-2xl space-y-4">
                <span class="text-[11px] font-semibold uppercase tracking-[0.18em] text-primary">
                    Galeri
                </span>
                <h1 class="text-3xl font-bold font-primary leading-tight tracking-[-0.025em] text-[#10243A] sm:text-4xl">
                    Jinggo Rental dalam gambar
                </h1>
                <p class="text-sm leading-7 text-[#66594F] sm:text-base">
                    Lihat armada yang siap menemani perjalanan Anda di Kuta Lombok dan sekitarnya.
                </p>
            </div>

            <div class="mt-10 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($gallery as $item)
                    <figure class="overflow-hidden rounded-[3px] border border-[#E8E5E1] bg-white">
                        <img src="{{ asset($item['image']) }}" alt="{{ $item['caption'] }}" width="800" height="600"
                            loading="lazy" decoding="async" class="aspect-[4/3] w-full object-cover">
                        <figcaption class="px-4 py-3 text-sm leading-6 text-[#66594F]">
                            {{ $item['caption'] }}
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.app>
