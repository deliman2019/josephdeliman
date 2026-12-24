<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Support\Cart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function show(Cart $cart): View
    {
        return view('shop.cart', [
            'lines' => $cart->lines(),
            'subtotal' => $cart->subtotal(),
            'shippingFee' => $cart->shippingFee(),
        ]);
    }

    public function store(Request $request, Product $product, Cart $cart): RedirectResponse
    {
        abort_unless($product->is_active, 404);
        $request->validate(['quantity' => ['nullable', 'integer', 'min:1', 'max:'.Cart::MAX_PER_PRODUCT]]);
        $quantity = max(1, $request->integer('quantity', 1));

        if (! $product->isInStock()) {
            return back()->with('error', "{$product->name} is out of stock.");
        }

        $cart->add($product, $quantity);

        return back()->with('status', "{$product->name} was added to your cart.");
    }

    public function update(Request $request, Product $product, Cart $cart): RedirectResponse
    {
        $request->validate(['quantity' => ['required', 'integer', 'min:0', 'max:'.Cart::MAX_PER_PRODUCT]]);
        $quantity = $request->integer('quantity');
        $cart->update($product, $quantity);

        return to_route('cart.show')->with('status', 'Your cart was updated.');
    }

    public function destroy(Product $product, Cart $cart): RedirectResponse
    {
        $cart->remove($product);

        return to_route('cart.show')->with('status', "{$product->name} was removed from your cart.");
    }
}
