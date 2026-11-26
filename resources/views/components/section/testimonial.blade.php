@php
    $firstRow = [
        ['name' => 'Andi Pratama', 'quote' => 'Motor diantar langsung ke villa kami di Kuta. Kondisinya bersih dan siap pakai, tinggal berangkat.'],
        ['name' => 'Maya Sari', 'quote' => 'Proses booking cepat, tinggal chat WhatsApp. Motor nyaman buat keliling pantai seharian.'],
        ['name' => 'Rizky Ramadhan', 'quote' => 'Sudah beberapa kali sewa di sini. Perawatan motornya rapi dan harga hariannya jelas.'],
        ['name' => 'Nabila Putri', 'quote' => 'Scoopy-nya ringan dan mudah dikendarai. Cocok buat pemula seperti saya.'],
        ['name' => 'Fajar Hidayat', 'quote' => 'Timnya ramah dan responsif kalau ada pertanyaan. Pengalaman sewa motor paling praktis selama di Lombok.'],
    ];

    $secondRow = [
        ['name' => 'Dewi Anggraini', 'quote' => 'PCX 160-nya nyaman buat perjalanan agak jauh. Helm juga disiapkan, jadi tidak perlu repot.'],
        ['name' => 'Bagus Setiawan', 'quote' => 'Pengiriman ke hotel tepat waktu, motor sudah siap dipakai. Recommended banget.'],
        ['name' => 'Sinta Wulandari', 'quote' => 'Harga sewa bersahabat dan tidak ada biaya tersembunyi. Puas banget sewa di Jinggo Rental.'],
        ['name' => 'Arif Maulana', 'quote' => 'NMAX-nya responsif dan stabil, enak untuk pergi ke viewpoint sebelum matahari terbenam.'],
        ['name' => 'Lia Permata', 'quote' => 'Pelayanan lokal yang ramah. Konsultasi rute juga dibantu, jadi liburan lebih mudah.'],
    ];
@endphp

<section id="testimonial" class="relative flex min-h-[31.25rem] w-full flex-col items-center justify-center overflow-hidden bg-white py-16">
    <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-16">
        <div class="mb-8 flex flex-col gap-3 lg:mb-14">
            <span class="text-[11px] font-semibold uppercase tracking-[0.18em] text-surface-dark-elevated/80">
                Testimoni Pelanggan
            </span>
            <h2 class="m-0 text-[32px] leading-[1.05] font-extrabold font-primary tracking-[-0.025em] text-[#10243A] md:text-[48px]">
                Cerita dari mereka yang sudah <span class="text-primary">jelajah Lombok</span>
            </h2>
        </div>
    </div>

    <div class="relative w-full overflow-hidden">
        <div class="group flex flex-row gap-[var(--gap)] overflow-hidden p-2 [--duration:20s] [--gap:1rem]">
            @for ($i = 0; $i < 4; $i++)
                <div class="flex shrink-0 flex-row justify-around gap-[var(--gap)] animate-marquee group-hover:[animation-play-state:paused]">
                    @foreach ($firstRow as $testimonial)
                        <figure class="relative w-80 cursor-pointer overflow-hidden rounded-xl border border-[#E8E5E1] p-6 transition-colors duration-200">
                            <figcaption class="font-semibold text-surface-dark/80">{{ $testimonial['name'] }}</figcaption>
                            <blockquote class="mt-2 text-xs leading-6 text-[#66594F] md:text-sm">"{{ $testimonial['quote'] }}"</blockquote>
                        </figure>
                    @endforeach
                </div>
            @endfor
        </div>

        <div class="group mt-4 flex flex-row gap-[var(--gap)] overflow-hidden p-2 [--duration:26s] [--gap:1rem]">
            @for ($i = 0; $i < 4; $i++)
                <div class="flex shrink-0 flex-row justify-around gap-[var(--gap)] animate-marquee group-hover:[animation-play-state:paused] [animation-direction:reverse]">
                    @foreach ($secondRow as $testimonial)
                        <figure class="relative w-80 cursor-pointer overflow-hidden rounded-xl border border-[#E8E5E1] p-6 transition-colors duration-200">
                            <figcaption class="font-semibold text-surface-dark/80">{{ $testimonial['name'] }}</figcaption>
                            <blockquote class="mt-2 text-xs leading-6 text-[#66594F] md:text-sm">"{{ $testimonial['quote'] }}"</blockquote>
                        </figure>
                    @endforeach
                </div>
            @endfor
        </div>

        <div class="pointer-events-none absolute top-0 left-0 z-50 h-full w-34 bg-linear-to-r from-white"></div>
        <div class="pointer-events-none absolute top-0 right-0 z-50 h-full w-34 bg-linear-to-l from-white"></div>
    </div>
</section>
