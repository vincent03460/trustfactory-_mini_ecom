<tr class="border-b border-gray-200 dark:border-gray-700 hover:bg-gray-200 dark:hover:bg-gray-700 transition-colors" wire:key="cart-item-{{ $item->id }}">
    <td class="px-6 py-4">
        <div class="flex items-center gap-4">
            @if($item->product && $item->product->image)
                <img
                    src="{{ asset('storage/' . $item->product->image) }}"
                    alt="{{ $item->product->name }}"
                    class="w-16 h-16 object-cover rounded-lg border border-gray-200 dark:border-gray-600"
                >
            @else
                <div class="w-16 h-16 bg-gray-200 dark:bg-gray-700 rounded-lg flex items-center justify-center">
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
            @endif
            <div>
                <h3 class="text-sm font-semibold text-gray-900 dark:text-white">
                    {{ $item->product?->name ?? 'Deleted product' }}
                </h3>
                @if($item->product)
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                        Stock: {{ $item->product->stock_quantity }}
                    </p>
                @endif
            </div>
        </div>
    </td>
    <td class="px-6 py-4">
        <span class="text-sm font-medium text-gray-900 dark:text-white">
            ${{ $item->product ? number_format($item->product->price, 2) : '-' }}
        </span>
    </td>
    <td class="px-6 py-4">
        <div
            class="flex items-center gap-2"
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
            <input
                type="number"
                wire:model.live.debounce.500ms="quantity"
                min="1"
                max="{{ $item->product?->stock_quantity ?? 0 }}"
                class="w-20 px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-900 dark:text-white hover:bg-gray-50 dark:hover:bg-gray-700 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 focus:bg-white dark:focus:bg-gray-700 transition-colors"
            >
            <div wire:loading wire:target="quantity" class="flex items-center gap-1 text-xs text-gray-500 dark:text-gray-400">
                <svg class="animate-spin h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </div>
        </div>
    </td>
    <td class="px-6 py-4">
        <span class="text-sm font-semibold text-gray-900 dark:text-white">
            ${{ $item->product ? number_format($this->subtotal, 2) : '-' }}
        </span>
    </td>
    <td class="px-6 py-4">
        <button
            x-data
            @click.prevent="
                Swal.fire({
                    title: 'Remove Item?',
                    html: 'Are you sure you want to remove <strong>{{ addslashes($item->product?->name ?? 'this item') }}</strong> from your cart?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Remove',
                    cancelButtonText: 'Cancel',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        $wire.remove();
                    }
                });
            "
            wire:loading.attr="disabled"
            class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-red-600 dark:text-red-400 bg-red-50 dark:bg-red-900/20 hover:bg-red-100 dark:hover:bg-red-900/30 rounded-lg transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
        >
            <span wire:loading.remove wire:target="remove" class="flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
                Remove
            </span>
            <span wire:loading wire:target="remove" class="flex items-center gap-1">
                <svg class="animate-spin h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Removing...
            </span>
        </button>
    </td>
</tr>
