<?php

namespace App\Http\Requests;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreUserCartRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'cart' => [
                'required',
                function ($attribute, $value, $fail) {
                    if (! $value) {
                        $fail('Cart not found.');
                    }
                },
            ],
            'cart_items' => [
                'required',
                'array',
                'min:1',
                function ($attribute, $value, $fail) {
                    if (empty($value)) {
                        $fail('Your cart is empty.');

                        return;
                    }

                    foreach ($value as $item) {
                        // Check product exists
                        if (! $item->product) {
                            $fail("Product in cart item #{$item->id} no longer exists.");

                            continue;
                        }

                        // Check quantity is valid
                        if ($item->quantity <= 0) {
                            $fail("Invalid quantity for product: {$item->product->name}.");

                            continue;
                        }

                        // Check stock availability
                        if ($item->product->stock_quantity < $item->quantity) {
                            $fail("Insufficient stock for {$item->product->name}. Available: {$item->product->stock_quantity}, Requested: {$item->quantity}.");

                            continue;
                        }

                        // Check product price is valid
                        if ($item->product->price <= 0) {
                            $fail("Invalid price for product: {$item->product->name}.");
                        }
                    }
                },
            ],
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $userId = Auth::id();
        $cart = Cart::where('user_id', $userId)->with(['items.product'])->first();

        $this->merge([
            'cart' => $cart,
            'cart_items' => $cart?->items ?? collect(),
        ]);
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'cart.required' => 'Cart not found.',
            'cart_items.required' => 'Your cart is empty.',
            'cart_items.min' => 'Your cart is empty.',
        ];
    }
}
