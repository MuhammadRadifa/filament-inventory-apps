<x-filament-widgets::widget>
    <x-filament::section>
        <div
            x-data="{ showStockInfo: false }"
            class="space-y-4"
        >
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-gray-950 dark:text-white">
                        Product Stock
                    </h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        Live aggregates from the database.
                    </p>
                </div>

                <div class="flex items-center gap-2">
                    {{-- Alpine.js: pure client-side show/hide toggle (no AJAX) --}}
                    <x-filament::button
                        color="gray"
                        icon="heroicon-o-eye"
                        x-on:click="showStockInfo = !showStockInfo"
                    >
                        <span x-text="showStockInfo ? 'Hide Stock Information' : 'Show Stock Information'"></span>
                    </x-filament::button>

                    {{-- Livewire: re-query the database --}}
                    <x-filament::button
                        color="primary"
                        icon="heroicon-o-arrow-path"
                        wire:click="refreshStats"
                        wire:loading.attr="disabled"
                    >
                        Refresh
                    </x-filament::button>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div class="rounded-xl border border-gray-200 p-4 dark:border-gray-700">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Total Product</p>
                    <p class="mt-1 text-2xl font-bold text-gray-950 dark:text-white">
                        {{ number_format($totalProduct) }}
                    </p>
                </div>

                <div class="rounded-xl border border-gray-200 p-4 dark:border-gray-700">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Total Stock</p>
                    <p class="mt-1 text-2xl font-bold text-gray-950 dark:text-white">
                        {{ number_format($totalStock) }}
                    </p>
                </div>

                <div class="rounded-xl border border-gray-200 p-4 dark:border-gray-700">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Stock Habis</p>
                    <p class="mt-1 text-2xl font-bold text-danger-600 dark:text-danger-400">
                        {{ number_format($stockHabis) }}
                    </p>
                </div>
            </div>

            {{-- Alpine.js toggled block --}}
            <div
                x-show="showStockInfo"
                x-collapse
                x-cloak
                class="rounded-xl bg-primary-50 p-4 text-sm dark:bg-primary-500/10"
            >
                <p class="font-medium text-gray-950 dark:text-white">Stock Information</p>
                <ul class="mt-2 space-y-1 text-gray-700 dark:text-gray-300">
                    <li>Total Stock: <span class="font-semibold">{{ number_format($totalStock) }}</span></li>
                    <li>Stock Habis: <span class="font-semibold">{{ number_format($stockHabis) }}</span></li>
                </ul>
            </div>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
