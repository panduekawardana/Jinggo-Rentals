<x-layouts.app title="Pengguna Jinggo Rental">
    <section class="w-full bg-white py-12 sm:py-16 lg:py-20">
        <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 md:px-10 lg:px-16">
            <div class="max-w-2xl space-y-4">
                <span class="text-[11px] font-semibold uppercase tracking-[0.18em] text-primary">
                    Komunitas Jinggo
                </span>
                <h1 class="text-3xl font-bold font-primary leading-tight tracking-[-0.025em] text-[#10243A] sm:text-4xl">
                    Pengguna Jinggo Rental
                </h1>
                <p class="text-sm leading-7 text-[#66594F] sm:text-base">
                    Jinggo Rental dipercaya oleh wisatawan dan warga lokal yang ingin menjelajahi Lombok dengan
                    praktis. Kenali siapa saja yang biasa menyewa armada kami.
                </p>
            </div>

            <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                <article class="rounded-lg border border-[#E8E5E1] bg-white p-6">
                    <h2 class="text-base font-semibold text-[#10243A]">Wisatawan</h2>
                    <p class="mt-2 text-sm leading-6 text-[#66594F]">
                        Motor diantar langsung ke hotel atau villa agar liburan dimulai tanpa perlu mencari transportasi.
                    </p>
                </article>
                <article class="rounded-lg border border-[#E8E5E1] bg-white p-6">
                    <h2 class="text-base font-semibold text-[#10243A]">Keluarga</h2>
                    <p class="mt-2 text-sm leading-6 text-[#66594F]">
                        Armada matic yang nyaman untuk pergi bersama ke pantai, restoran, dan tempat wisata sekitar Kuta.
                    </p>
                </article>
                <article class="rounded-lg border border-[#E8E5E1] bg-white p-6">
                    <h2 class="text-base font-semibold text-[#10243A]">Rider Lokal</h2>
                    <p class="mt-2 text-sm leading-6 text-[#66594F]">
                        Pilihan harian untuk perjalanan kerja dan kebutuhan mobilitas di sekitar Lombok Tengah.
                    </p>
                </article>
            </div>

            <div class="mt-12 border-t border-[#E8E5E1] pt-8">
                <h2 class="text-xl font-semibold font-primary text-[#10243A]">Pelanggan terdaftar</h2>
                @forelse ($users as $user)
                    <ul class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                        <li class="rounded-[3px] border border-[#E8E5E1] px-4 py-3">
                            <p class="text-sm font-semibold text-[#10243A]">{{ $user->name }}</p>
                            <p class="text-xs text-[#8B8178]">{{ $user->email }}</p>
                        </li>
                    </ul>
                @empty
                    <p class="mt-3 text-sm leading-6 text-[#66594F]">
                        Belum ada pelanggan terdaftar. Hubungi kami via WhatsApp untuk mulai menyewa.
                    </p>
                @endforelse
            </div>
        </div>
    </section>
</x-layouts.app>
