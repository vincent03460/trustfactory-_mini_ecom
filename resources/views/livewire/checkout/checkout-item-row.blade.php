<div class="px-6 py-4 flex items-center gap-4">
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
    <div class="flex-1">
        <h3 class="text-sm font-semibold text-gray-900 dark:text-white">
            {{ $item->product?->name ?? 'Deleted product' }}
        </h3>
        <div class="flex items-center gap-4 mt-2">
            <div class="flex items-center gap-2">
                <label class="text-xs text-gray-500 dark:text-gray-400">Quantity:</label>
                <div class="flex items-center gap-2">
                    <input
                        type="number"
                        value="{{ $quantity }}"
                        readonly
                        disabled
                        class="w-20 px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-white cursor-not-allowed opacity-75"
                    >
                </div>
            </div>
            @if($item->product)
                <p class="text-xs text-gray-500 dark:text-gray-400">
                    Stock: {{ $item->product->stock_quantity }}
                </p>
            @endif
        </div>
        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
            ${{ $item->product ? number_format($item->product->price, 2) : '0.00' }} each
        </p>
    </div>
    <div class="text-right">
        <p class="text-sm font-semibold text-gray-900 dark:text-white">
            ${{ $item->product ? number_format($this->subtotal, 2) : '0.00' }}
        </p>
    </div>
</div>
