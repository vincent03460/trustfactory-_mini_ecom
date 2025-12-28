<x-app-layout>
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-6xl mx-auto">
            <a
                href="{{ route('products.index') }}"
                class="inline-flex items-center gap-2 text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 font-medium mb-6 transition-colors"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back to Products
            </a>

            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl overflow-hidden border border-gray-100 dark:border-gray-700">
                <div class="grid grid-cols-1 lg:grid-cols-2">
                    <!-- Image Section -->
                    <div class="bg-gray-50 dark:bg-gray-900/50 flex items-center justify-center p-12 min-h-[500px]">
                        <div class="w-full max-w-md aspect-square bg-gray-200 dark:bg-gray-700 flex items-center justify-center rounded-2xl shadow-inner">
                            <svg class="w-48 h-48 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                    </div>

                    <!-- Product Info Section -->
                    <div class="p-8 lg:p-12 space-y-8">
                        <!-- Product Name -->
                        <div>
                            <h1 class="text-4xl lg:text-5xl font-bold text-gray-900 dark:text-white mb-3 leading-tight">
                                {{ $product->name }}
                            </h1>
                        </div>

                        <!-- Price Section -->
                        <div class="flex items-baseline gap-4">
                            <span class="text-5xl lg:text-6xl font-extrabold text-blue-600 dark:text-blue-400">
                                ${{ number_format($product->price, 2) }}
                            </span>
                            @if($product->stock_quantity > 10)
                                <span class="px-4 py-2 text-sm font-semibold rounded-lg bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200 border border-green-200 dark:border-green-700">
                                    {{ $product->stock_quantity }} in stock
                                </span>
                            @elseif($product->stock_quantity > 0 && $product->stock_quantity <= 10)
                                <span class="px-4 py-2 text-sm font-semibold rounded-lg bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200 border border-yellow-200 dark:border-yellow-700">
                                    {{ $product->stock_quantity }} low in stock
                                </span>
                            @else
                                <span class="px-4 py-2 text-sm font-semibold rounded-lg bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200 border border-red-200 dark:border-red-700">
                                    Out of stock
                                </span>
                            @endif
                        </div>

                        <!-- Add to Cart Section -->
                        <div class="pt-6 border-t border-gray-200 dark:border-gray-700">
                            @livewire('add-to-cart', ['product' => $product])
                        </div>

                        <!-- Product Features -->
                        <div class="pt-6 border-t border-gray-200 dark:border-gray-700">
                            <div class="space-y-4">
                                <div class="flex items-start gap-4 p-4 rounded-xl bg-blue-50/50 dark:bg-blue-900/10 border border-blue-100 dark:border-blue-800/30">
                                    <div class="flex-shrink-0 w-10 h-10 rounded-lg bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center">
                                        <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-900 dark:text-white mb-1">{{ $product->stock_quantity }} in Stock</p>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">Item is ready to ship immediately</p>
                                    </div>
                                </div>
                                <div class="flex items-start gap-4 p-4 rounded-xl bg-green-50/50 dark:bg-green-900/10 border border-green-100 dark:border-green-800/30">
                                    <div class="flex-shrink-0 w-10 h-10 rounded-lg bg-green-100 dark:bg-green-900/30 flex items-center justify-center">
                                        <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-900 dark:text-white mb-1">Fast Delivery</p>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">Estimated 2-3 business days</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
