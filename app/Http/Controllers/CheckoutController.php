<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Mail\NewOrderReceived;
use App\Models\Order;
use App\Models\Product;
use App\Support\Cart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class CheckoutController extends Controller
{
    public function create(Cart $cart): View|RedirectResponse
    {
        if ($cart->isEmpty()) {
            return to_route('cart.show');
        }

        return view('shop.checkout', [
            'lines' => $cart->lines(),
            'subtotal' => $cart->subtotal(),
            'shippingFee' => $cart->shippingFee(),
        ]);
    }

    /**
     * Place the order: prices come from the products (not the browser), and stock is
     * reserved inside a transaction so two customers cannot buy the last item.
     */
    public function store(CheckoutRequest $request, Cart $cart): RedirectResponse
    {
        $lines = $cart->lines();

        if ($lines->isEmpty()) {
            return to_route('cart.show')->with('error', 'Your cart is empty.');
        }

        $order = DB::transaction(function () use ($request, $lines): Order {
            $products = Product::query()->whereKey($lines->pluck('product.id'))->lockForUpdate()->get()->keyBy('id');

            foreach ($lines as $line) {
                $product = $products[$line['product']->id];

                if (! $product->is_active || $product->stock < $line['quantity']) {
                    throw ValidationException::withMessages(['cart' => "Sorry, only {$product->stock} of {$product->name} left. Please update your cart."]);
                }
            }

            $subtotal = (int) $lines->sum(fn (array $line): int => $products[$line['product']->id]->price * $line['quantity']);
            $shippingFee = Order::shippingFeeFor($subtotal);

            $order = Order::create([
                ...$request->validated(),
                'reference' => Order::newReference(),
                'subtotal' => $subtotal,
                'shipping_fee' => $shippingFee,
                'total' => $subtotal + $shippingFee,
                'status' => Order::STATUS_PENDING,
            ]);

            foreach ($lines as $line) {
                $product = $products[$line['product']->id];
                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'inclusion' => $product->inclusion,
                    'unit_price' => $product->price,
                    'quantity' => $line['quantity'],
                    'line_total' => $product->price * $line['quantity'],
                ]);
                $product->decrement('stock', $line['quantity']);
            }

            return $order;
        });

        $cart->clear();
        $request->session()->push('placed_orders', $order->reference);
        $this->alertShop($order);

        return to_route('orders.show', $order);
    }

    /**
     * Email the shop about the new order. A mail problem must not stop the customer's order.
     */
    private function alertShop(Order $order): void
    {
        if (blank(config('shop.notify_email'))) {
            return;
        }

        try {
            Mail::to(config('shop.notify_email'))->send(new NewOrderReceived($order));
        } catch (Throwable $exception) {
            report($exception);
        }
    }

    /**
     * The thank-you page; only the browser that placed the order can see it.
     */
    public function show(Order $order): View
    {
        abort_unless(in_array($order->reference, session('placed_orders', []), true), 404);

        return view('shop.order', ['order' => $order->load('items')]);
    }
}
