<x-layouts.app title="Semua Motor Rental Jinggo Rental">
    <section class="w-full bg-white py-12 sm:py-16 lg:py-20">
        <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 md:px-10 lg:px-16">
            <div class="max-w-2xl space-y-4">
                <span class="text-[11px] font-semibold uppercase tracking-[0.18em] text-primary">
                    Armada Lengkap
                </span>
                <h1 class="text-3xl font-bold font-primary leading-tight tracking-[-0.025em] text-[#10243A] sm:text-4xl">
                    Semua jenis motor rental
                </h1>
                <p class="text-sm leading-7 text-[#66594F] sm:text-base">
                    Telusuri seluruh armada Jinggo Rental. Saring berdasarkan kategori, kapasitas mesin, tarif
                    harian, atau cari nama motor tertentu.
                </p>
            </div>

            <form method="GET" action="{{ route('rental') }}"
                class="mt-6 flex flex-wrap items-center gap-2 rounded-lg border border-hairline p-3">
                <label for="search" class="sr-only">Cari motor</label>
                <input type="search" id="search" name="search" value="{{ $filters['search'] }}"
                    placeholder="Cari motor..." maxlength="80"
                    class="min-w-48 flex-1 rounded-md border border-hairline bg-surface-card px-3 py-2 text-sm text-ink placeholder:text-muted focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">

                <label for="category" class="sr-only">Kategori</label>
                <select id="category" name="category" onchange="this.form.submit()"
                    class="rounded-md border border-hairline bg-surface-card px-3 py-2 text-sm text-ink focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $key => $label)
                        <option value="{{ $key }}" @selected($filters['category'] === $key)>{{ $label }}</option>
                    @endforeach
                </select>

                <label for="engineCc" class="sr-only">Kapasitas mesin</label>
                <select id="engineCc" name="engineCc" onchange="this.form.submit()"
                    class="rounded-md border border-hairline bg-surface-card px-3 py-2 text-sm text-ink focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
                    <option value="">Semua cc</option>
                    @foreach ($engineCapacities as $key => $label)
                        <option value="{{ $key }}" @selected($filters['engineCc'] === (string) $key)>{{ $label }}</option>
                    @endforeach
                </select>

                <label for="priceRange" class="sr-only">Tarif harian</label>
                <select id="priceRange" name="priceRange" onchange="this.form.submit()"
                    class="rounded-md border border-hairline bg-surface-card px-3 py-2 text-sm text-ink focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
                    <option value="">Semua tarif</option>
                    @foreach ($priceRanges as $key => $label)
                        <option value="{{ $key }}" @selected($filters['priceRange'] === $key)>{{ $label }}</option>
                    @endforeach
                </select>

                <label for="sort" class="sr-only">Urutkan</label>
                <select id="sort" name="sort" onchange="this.form.submit()"
                    class="rounded-md border border-hairline bg-surface-card px-3 py-2 text-sm text-ink focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
                    @foreach ($sorts as $key => $label)
                        <option value="{{ $key }}" @selected($filters['sort'] === $key)>{{ $label }}</option>
                    @endforeach
                </select>

                <button type="submit"
                    class="inline-flex items-center rounded-md bg-primary px-4 py-2 text-sm font-semibold text-on-primary transition-colors duration-200 hover:bg-primary-active focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                    Cari
                </button>

                @if ($filters['search'] !== '' || $filters['category'] !== '' || $filters['engineCc'] !== '' || $filters['priceRange'] !== '')
                    <a href="{{ route('rental') }}"
                        class="text-sm font-medium text-muted underline underline-offset-2 transition-colors duration-200 hover:text-ink">
                        Reset
                    </a>
                @endif
            </form>

            <p class="mt-8 text-sm text-[#66594F]">
                Menampilkan <span class="font-semibold text-[#10243A]">{{ $motorbikes->count() }}</span> motor.
            </p>

            @if ($motorbikes->isNotEmpty())
                <div class="mt-4 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($motorbikes as $motorbike)
                        <x-fleet-card :motorbike="$motorbike" />
                    @endforeach
                </div>
            @else
                <div class="mt-4 rounded-lg border border-dashed border-[#E8E5E1] bg-[#FAF9F8] px-6 py-12 text-center">
                    <p class="text-base font-semibold text-[#10243A]">Tidak ada motor yang cocok dengan filter ini.</p>
                    <p class="mt-2 text-sm text-[#66594F]">Coba ubah kata kunci atau atur ulang filter pencarian.</p>
                    <a href="{{ route('rental') }}"
                        class="mt-5 inline-flex items-center justify-center rounded-[3px] bg-primary px-5 py-2.5 text-sm font-semibold text-white transition-colors duration-200 hover:bg-primary-active focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                        Lihat semua motor
                    </a>
                </div>
            @endif
        </div>
    </section>
</x-layouts.app>
