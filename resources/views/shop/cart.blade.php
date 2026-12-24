<x-shop-layout title="Your cart">
    <section class="mx-auto max-w-6xl px-4 pt-10 sm:px-6">
        <h1 class="font-display text-3xl font-bold text-powder-900">Your cart</h1>

        @if ($lines->isEmpty())
            <div class="card mt-6 p-12 text-center">
                <p class="font-display text-xl font-bold text-slate-800">Your cart is empty</p>
                <p class="mt-1 text-sm text-slate-500">Find a set you like and add it here.</p>
                <a href="{{ route('shop.index') }}" class="btn-primary mt-6">Browse the shop</a>
            </div>
        @else
            <div class="mt-6 grid gap-6 lg:grid-cols-[1fr_20rem]">
                <ul class="card divide-y divide-powder-100">
                    @foreach ($lines as ['product' => $product, 'quantity' => $quantity, 'line_total' => $lineTotal])
                        <li class="flex flex-wrap items-center gap-4 p-4 sm:flex-nowrap">
                            <a href="{{ route('shop.show', $product) }}" class="size-20 shrink-0 rounded-2xl bg-powder-50 p-2"><x-product-image :product="$product" /></a>
                            <div class="min-w-0 flex-1">
                                <a href="{{ route('shop.show', $product) }}" class="font-display text-lg font-bold text-slate-800 hover:text-powder-700">{{ $product->name }}</a>
                                @if ($product->inclusion)
                                    <p class="text-xs text-slate-500">with {{ $product->inclusion }}</p>
                                @endif
                                <p class="text-sm font-bold text-powder-700">{{ \App\Models\Product::peso($product->price) }}</p>
                            </div>
                            <form method="POST" action="{{ route('cart.update', $product) }}" class="flex items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <label for="quantity-{{ $product->id }}" class="sr-only">Quantity of {{ $product->name }}</label>
                                <input id="quantity-{{ $product->id }}" type="number" name="quantity" value="{{ $quantity }}" min="0" max="{{ min($product->stock, \App\Support\Cart::MAX_PER_PRODUCT) }}" class="field w-20 text-center">
                                <button type="submit" class="text-xs font-bold text-powder-700 hover:text-powder-900">Update</button>
                            </form>
                            <p class="w-24 text-right font-extrabold text-slate-800">{{ \App\Models\Product::peso($lineTotal) }}</p>
                            <form method="POST" action="{{ route('cart.destroy', $product) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="flex size-8 items-center justify-center rounded-full text-slate-400 hover:bg-blush-100 hover:text-blush-600" aria-label="Remove {{ $product->name }}">×</button>
                            </form>
                        </li>
                    @endforeach
                </ul>

                <aside class="card h-fit p-5">
                    <h2 class="font-display text-lg font-bold text-slate-800">Summary</h2>
                    <div class="mt-4"><x-order-summary :subtotal="$subtotal" :shipping-fee="$shippingFee" /></div>
                    <a href="{{ route('checkout.create') }}" class="btn-pink mt-5 w-full py-3">Check out</a>
                    <a href="{{ route('shop.index') }}" class="mt-3 block text-center text-sm font-bold text-powder-700 hover:text-powder-900">Continue shopping</a>
                </aside>
            </div>
        @endif
    </section>
</x-shop-layout>
