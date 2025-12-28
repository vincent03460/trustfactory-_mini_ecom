<div
    class="container mx-auto px-4 py-8"
    x-data
    @show-stock-warning.window="
        Swal.fire({
            title: 'Insufficient Stock',
            html: 'The quantity you entered exceeds available stock. <strong>' + $event.detail.stockQuantity + '</strong> is the maximum available for <strong>' + $event.detail.productName + '</strong>. Quantity has been adjusted to match available stock.',
            icon: 'warning',
            confirmButtonColor: '#3b82f6',
            confirmButtonText: 'OK'
        });
    "
>
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">Checkout</h1>
        <p class="text-gray-600 dark:text-gray-400">Review your order before proceeding</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Order Summary -->
        <div class="lg:col-span-2">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-xl font-semibold text-gray-900 dark:text-white">Order Summary</h2>
                </div>
                <div class="divide-y divide-gray-200 dark:divide-gray-700">
                    @foreach($cartItems as $item)
                        <livewire:checkout.checkout-item-row :item="$item" :key="'checkout-item-' . $item->id" />
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Order Total -->
        <div class="lg:col-span-1">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 sticky top-4">
                <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Order Total</h2>
                <div class="space-y-3 mb-6">
                    <div class="flex justify-between text-sm text-gray-600 dark:text-gray-400">
                        <span>Subtotal</span>
                        <span>${{ number_format($total, 2) }}</span>
                    </div>
                    <div class="flex justify-between text-sm text-gray-600 dark:text-gray-400">
                        <span>Shipping</span>
                        <span>Free</span>
                    </div>
                    <div class="border-t border-gray-200 dark:border-gray-700 pt-3">
                        <div class="flex justify-between">
                            <span class="text-lg font-semibold text-gray-900 dark:text-white">Total</span>
                            <span class="text-lg font-bold text-blue-600 dark:text-blue-400">${{ number_format($total, 2) }}</span>
                        </div>
                    </div>
                </div>
                <div class="space-y-3">
                    <a
                        href="{{ route('cart.index') }}"
                        class="block w-full text-center px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 rounded-lg transition-colors"
                    >
                        Back to Cart
                    </a>
                    <button
                        wire:click="placeOrder"
                        wire:loading.attr="disabled"
                        type="button"
                        class="w-full bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 text-white font-semibold py-3 px-6 rounded-lg transition-colors shadow-md hover:shadow-lg disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2"
                    >
                        <span wire:loading.remove wire:target="placeOrder">Place Order</span>
                        <span wire:loading wire:target="placeOrder" class="flex items-center gap-2">
                            <svg class="animate-spin h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Processing...
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
