<?php

use Livewire\Component;

new class extends Component {
    //
};
?>

<nav class="border px-6 py-3">
    <div class="max-w-7xl mx-auto flex items-center justify-between">
        <!-- Menu -->
        <div class="flex  items-center gap-6">
            <div class="text-[28px] tracking-[-0.7px] font-primary font-bold">
                Jinggo Rental </div>
            <a href="/" class="text-gray-600 hover:text-blue-600">
                Home
            </a>

            <a href="/users" class="text-gray-600 hover:text-blue-600">
                Users
            </a>

            <a href="/about" class="text-gray-600 hover:text-blue-600">
                About
            </a>
        </div>

        <!-- Button -->
        <x-button target="_blank" rel="noopener noreferrer" class="bg-green-600">
            Kosultasi Gratis
        </x-button>
    </div>
</nav>
