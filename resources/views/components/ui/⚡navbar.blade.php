<?php

use Livewire\Component;

new class extends Component {
    public bool $mobileMenuOpen = false;

    public function toggleMobileMenu(): void
    {
        $this->mobileMenuOpen = !$this->mobileMenuOpen;
    }
};
?>

<nav class="border-b border-surface-dark-elevated/20 px-4 py-2 sm:px-6 lg:px-10" aria-label="Main navigation">
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-4">
        <div class="flex items-center gap-6">
            <a href="/"
                class="whitespace-nowrap font-primary text-xl font-bold tracking-[-0.7px] sm:text-2xl lg:text-[28px]">
                Jinggo Rental
            </a>

            <div class="hidden items-center gap-1 text-sm lg:flex">
                <a href="{{ route('home') }}"
                    class="rounded-xs px-4 py-1.5 text-gray-600 transition-colors duration-200 hover:bg-surface-dark-elevated/5">
                    Home
                </a>
                <a href="{{ route('rental') }}"
                    class="rounded-xs px-4 py-1.5 text-gray-600 transition-colors duration-200 hover:bg-surface-dark-elevated/5">
                    Rental
                </a>
                <a href="{{ route('about') }}"
                    class="rounded-xs px-4 py-1.5 text-gray-600 transition-colors duration-200 hover:bg-surface-dark-elevated/5">
                    About
                </a>
                <a href="{{ route('contact') }}"
                    class="rounded-xs px-4 py-1.5 text-gray-600 transition-colors duration-200 hover:bg-surface-dark-elevated/5">
                    Contact
                </a>
                <a href="{{ route('galeri') }}"
                    class="rounded-xs px-4 py-1.5 text-gray-600 transition-colors duration-200 hover:bg-surface-dark-elevated/5">
                    Galeri
                </a>
            </div>
        </div>

        <div class="hidden lg:block">
            <x-button target="_blank" variant="success" rel="noopener noreferrer" class="bg-green-600">
                Kosultasi Gratis
            </x-button>
        </div>

        <button type="button"
            class="inline-flex items-center justify-center rounded-md p-2 text-ink transition-colors duration-200 hover:bg-surface-dark-elevated/10 lg:hidden"
            wire:click="toggleMobileMenu" aria-expanded="{{ $mobileMenuOpen ? 'true' : 'false' }}"
            aria-controls="mobile-menu" aria-label="{{ $mobileMenuOpen ? 'Tutup menu' : 'Buka menu' }}">
            @if ($mobileMenuOpen)
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"
                    aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            @else
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"
                    aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5" />
                </svg>
            @endif
        </button>
    </div>

    @if ($mobileMenuOpen)
        <div id="mobile-menu" class="mx-auto mt-2 max-w-7xl border-t border-hairline-soft pt-2 lg:hidden">
            <div class="flex flex-col gap-1 py-2 text-sm">
                <a href="{{ route('home') }}"
                    class="rounded-md px-3 py-2 text-gray-600 transition-colors duration-200 hover:bg-surface-dark-elevated/10">
                    Home
                </a>
                <a href="{{ route('rental') }}"
                    class="rounded-md px-3 py-2 text-gray-600 transition-colors duration-200 hover:bg-surface-dark-elevated/10">
                    Rental
                </a>
                <a href="{{ route('about') }}"
                    class="rounded-md px-3 py-2 text-gray-600 transition-colors duration-200 hover:bg-surface-dark-elevated/10">
                    About
                </a>
                <a href="{{ route('contact') }}"
                    class="rounded-md px-3 py-2 text-gray-600 transition-colors duration-200 hover:bg-surface-dark-elevated/10">
                    Contact
                </a>
                <a href="{{ route('galeri') }}"
                    class="rounded-md px-3 py-2 text-gray-600 transition-colors duration-200 hover:bg-surface-dark-elevated/10">
                    Galeri
                </a>
            </div>
            <x-button target="_blank" variant="success" rel="noopener noreferrer"
                class="mb-2 w-full justify-center bg-green-600">
                Kosultasi Gratis
            </x-button>
        </div>
    @endif
</nav>
