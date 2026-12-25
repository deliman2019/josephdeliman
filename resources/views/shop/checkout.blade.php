<x-shop-layout title="Checkout">
    <section class="mx-auto max-w-6xl px-4 pt-10 sm:px-6">
        <h1 class="font-display text-3xl font-bold text-powder-900">Checkout</h1>

        <form method="POST" action="{{ route('checkout.store') }}" class="mt-6 grid gap-6 lg:grid-cols-[1fr_22rem]">
            @csrf
            <div class="card space-y-5 p-6">
                <h2 class="font-display text-lg font-bold text-slate-800">Delivery details</h2>
                <div class="grid gap-5 sm:grid-cols-2">
                    @foreach ([
                        ['customer_name', 'Full name', 'text', 'Juan Dela Cruz', true, 'name'],
                        ['phone', 'Mobile number', 'tel', '0917 123 4567', true, 'tel'],
                        ['email', 'Email (for your order confirmation)', 'email', 'you@example.com', true, 'email'],
                        ['city', 'City / Municipality', 'text', 'Davao City', true, 'address-level2'],
                    ] as [$name, $label, $type, $placeholder, $required, $autocomplete])
                        <div>
                            <label for="{{ $name }}" class="field-label">{{ $label }}</label>
                            <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name) }}" placeholder="{{ $placeholder }}" autocomplete="{{ $autocomplete }}" @required($required) class="field @error($name) border-blush-400 @enderror">
                            @error($name) <p class="mt-1 text-xs font-semibold text-blush-600">{{ $message }}</p> @enderror
                        </div>
                    @endforeach
                </div>
                <div>
                    <label for="address" class="field-label">Complete address</label>
                    <textarea id="address" name="address" rows="2" required autocomplete="street-address" placeholder="House no., street, barangay" class="field @error('address') border-blush-400 @enderror">{{ old('address') }}</textarea>
                    @error('address') <p class="mt-1 text-xs font-semibold text-blush-600">{{ $message }}</p> @enderror
                </div>

                <fieldset class="group">
                    <legend class="field-label">Payment</legend>
                    <div class="grid grid-cols-3 gap-3">
                        @foreach (\App\Models\Order::PAYMENT_METHODS as $value => $label)
                            <label class="flex cursor-pointer items-center gap-2 rounded-2xl border border-powder-200 bg-white px-4 py-3 text-sm font-bold text-slate-700 has-checked:border-powder-500 has-checked:bg-powder-50 has-checked:ring-2 has-checked:ring-powder-200">
                                <input type="radio" name="payment_method" value="{{ $value }}" class="accent-powder-600" @checked(old('payment_method', 'gcash') === $value) required>
                                {{ $label }}
                            </label>
                        @endforeach
                    </div>
                    @error('payment_method') <p class="mt-1 text-xs font-semibold text-blush-600">{{ $message }}</p> @enderror
                    <x-payment-qr method="gcash" class="mt-3 hidden group-has-[input[value=gcash]:checked]:flex" />
                    <x-payment-qr method="bank" class="mt-3 hidden group-has-[input[value=bank]:checked]:flex" />
                    <x-payment-qr method="maribank" class="mt-3 hidden group-has-[input[value=maribank]:checked]:flex" />
                </fieldset>

                <div>
                    <label for="notes" class="field-label">Notes for us (optional)</label>
                    <textarea id="notes" name="notes" rows="2" placeholder="Landmarks, preferred delivery time…" class="field">{{ old('notes') }}</textarea>
                </div>
            </div>

            <aside class="card h-fit p-5">
                <h2 class="font-display text-lg font-bold text-slate-800">Your order</h2>
                <ul class="mt-4 space-y-3 text-sm">
                    @foreach ($lines as ['product' => $product, 'quantity' => $quantity, 'line_total' => $lineTotal])
                        <li class="flex items-center gap-3">
                            <span class="size-12 shrink-0 rounded-xl bg-powder-50 p-1"><x-product-image :product="$product" /></span>
                            <span class="min-w-0 flex-1"><span class="font-bold text-slate-800">{{ $product->name }}</span> <span class="text-slate-400">× {{ $quantity }}</span></span>
                            <span class="font-bold text-slate-800">{{ \App\Models\Product::peso($lineTotal) }}</span>
                        </li>
                    @endforeach
                </ul>
                <div class="mt-4 border-t border-powder-100 pt-4"><x-order-summary :subtotal="$subtotal" :shipping-fee="$shippingFee" /></div>
                <button type="submit" class="btn-pink mt-5 w-full py-3">Place order</button>
                <p class="mt-3 text-center text-xs text-slate-400">We'll message you to confirm before shipping.</p>
            </aside>
        </form>
    </section>
</x-shop-layout>
