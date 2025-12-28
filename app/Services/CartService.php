<?php

namespace App\Services;

use App\Enum\OrderStatus;
use App\Jobs\LowStockNotificationJob;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CartService
{
    public function getOrCreateCart(int $userId): Cart
    {
        return Cart::firstOrCreate(['user_id' => $userId]);
    }

    public function addItem(int $userId, int $productId, int $quantity = 1): CartItem
    {
        try {
            DB::beginTransaction();

            $cart = $this->getOrCreateCart($userId);

            // Lock product to check stock availability
            $product = Product::lockForUpdate()->findOrFail($productId);

            $cartItem = CartItem::where('cart_id', $cart->id)
                ->where('product_id', $productId)
                ->first();

            $newQuantity = $cartItem ? ($cartItem->quantity + $quantity) : $quantity;

            // Validate stock availability
            if ($newQuantity > $product->stock_quantity) {
                DB::rollBack();
                throw new \Exception("Insufficient stock. Available: {$product->stock_quantity}, Requested: {$newQuantity}");
            }

            if ($cartItem) {
                $cartItem->increment('quantity', $quantity);
                $cartItem->refresh();
            } else {
                $cartItem = CartItem::create([
                    'cart_id' => $cart->id,
                    'product_id' => $productId,
                    'quantity' => $quantity,
                ]);
            }

            DB::commit();

            return $cartItem;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to add item to cart', [
                'user_id' => $userId,
                'product_id' => $productId,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    public function updateQuantity(int $userId, int $cartItemId, int $quantity): CartItem
    {
        try {
            DB::beginTransaction();

            $cart = $this->getOrCreateCart($userId);

            $cartItem = CartItem::where('cart_id', $cart->id)
                ->where('id', $cartItemId)
                ->firstOrFail();

            if ($quantity <= 0) {
                $cartItem->delete();
                DB::commit();

                return $cartItem;
            }

            // Lock product to validate stock
            $product = Product::lockForUpdate()->find($cartItem->product_id);

            if (! $product) {
                DB::rollBack();
                throw new \Exception('Product not found');
            }

            if ($quantity > $product->stock_quantity) {
                DB::rollBack();
                throw new \Exception("Insufficient stock. Available: {$product->stock_quantity}, Requested: {$quantity}");
            }

            $cartItem->update(['quantity' => $quantity]);

            DB::commit();

            return $cartItem->fresh();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to update cart item quantity', [
                'user_id' => $userId,
                'cart_item_id' => $cartItemId,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    public function removeItem(int $userId, int $cartItemId): bool
    {
        try {
            DB::beginTransaction();

            $cart = $this->getOrCreateCart($userId);

            $cartItem = CartItem::where('cart_id', $cart->id)
                ->where('id', $cartItemId)
                ->firstOrFail();

            $cartItem->delete();

            DB::commit();

            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to remove cart item', [
                'user_id' => $userId,
                'cart_item_id' => $cartItemId,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    public function getCart(int $userId): Cart
    {
        return Cart::with(['items.product'])
            ->where('user_id', $userId)
            ->firstOrCreate(['user_id' => $userId]);
    }

    public function getItemCount(int $userId): int
    {
        $cart = Cart::where('user_id', $userId)->first();

        if (! $cart) {
            return 0;
        }

        return $cart->items()->sum('quantity');
    }

    public function checkout(int $userId): array
    {
        try {
            DB::beginTransaction();

            $cart = $this->getCart($userId);

            if ($cart->items()->count() === 0) {
                DB::rollBack();

                return [
                    'success' => false,
                    'message' => 'Your cart is empty.',
                ];
            }

            // Lock and validate all products in a single pass
            $lockedProducts = [];
            $insufficientStock = [];
            $totalAmount = 0;

            foreach ($cart->items as $item) {
                // Lock the product row to prevent race conditions
                $product = Product::lockForUpdate()->find($item->product_id);

                if (! $product) {
                    $insufficientStock[] = [
                        'product' => $item->product?->name ?? 'Unknown Product',
                        'requested' => $item->quantity,
                        'available' => 0,
                    ];

                    continue;
                }

                if ($product->stock_quantity < $item->quantity) {
                    $insufficientStock[] = [
                        'product' => $product->name,
                        'requested' => $item->quantity,
                        'available' => $product->stock_quantity,
                    ];

                    continue;
                }

                // Store locked product for later use
                $lockedProducts[$item->product_id] = $product;
                $totalAmount += $product->price * $item->quantity;
            }

            // If any items have insufficient stock, return error
            if (! empty($insufficientStock)) {
                DB::rollBack();
                $message = 'Some items in your cart have insufficient stock: ';
                $messages = [];
                foreach ($insufficientStock as $item) {
                    $messages[] = "{$item['product']} (requested: {$item['requested']}, available: {$item['available']})";
                }

                return [
                    'success' => false,
                    'message' => $message.implode(', ', $messages),
                    'insufficient_stock' => $insufficientStock,
                ];
            }

            // Create order
            $order = Order::create([
                'user_id' => $userId,
                'total_amount' => $totalAmount,
                'status' => OrderStatus::PENDING->value,
            ]);

            // Create order details and decrement stock using already-locked products
            $lowStockProducts = [];

            foreach ($cart->items as $item) {
                $product = $lockedProducts[$item->product_id] ?? null;

                if (! $product) {
                    DB::rollBack();

                    return [
                        'success' => false,
                        'message' => 'Product not found for cart item.',
                    ];
                }

                OrderDetail::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $product->price,
                ]);

                $product->decrement('stock_quantity', $item->quantity);

                // Check for low stock and notify admin if needed
                $updatedStock = $product->fresh()->stock_quantity;
                if ($updatedStock <= config('shop_setting.low_stock_threshold', 5)) {
                    $lowStockProducts[] = $product->name;
                }
            }

            // Clear cart after successful checkout
            $cart->items()->delete();

            DB::commit();

            // Remove duplicates and dispatch job if there are low stock products
            if (! empty($lowStockProducts)) {
                $uniqueLowStockProducts = array_unique($lowStockProducts);
                try {
                    dispatch(new LowStockNotificationJob(array_values($uniqueLowStockProducts)));
                    Log::info('Low stock notification job dispatched', [
                        'products' => $uniqueLowStockProducts,
                        'count' => count($uniqueLowStockProducts),
                    ]);
                } catch (\Exception $e) {
                    Log::error('Failed to dispatch low stock notification job', [
                        'error' => $e->getMessage(),
                        'products' => $uniqueLowStockProducts,
                    ]);
                }
            }

            return [
                'success' => true,
                'message' => 'Order placed successfully!',
                'order_id' => $order->id,
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to checkout', [
                'user_id' => $userId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return [
                'success' => false,
                'message' => 'Failed to place order: '.$e->getMessage(),
            ];
        }
    }
}
