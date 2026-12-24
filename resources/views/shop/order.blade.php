<x-shop-layout title="Thank you">
    <section class="mx-auto max-w-2xl px-4 pt-12 sm:px-6">
        <div class="card overflow-hidden">
            <div class="bg-gradient-to-br from-powder-200 to-blush-100 px-6 py-10 text-center">
                <span class="mx-auto flex size-14 items-center justify-center rounded-full bg-white text-2xl text-powder-600 shadow-sm">✓</span>
                <h1 class="mt-4 font-display text-3xl font-bold text-powder-900">Thank you, {{ \Illuminate\Support\Str::before($order->customer_name, ' ') }}!</h1>
                <p class="mt-2 text-sm text-slate-600">Your order <span class="font-extrabold text-powder-800">{{ $order->reference }}</span> was received. We'll message {{ $order->phone }} to confirm it.</p>
            </div>
            <div class="space-y-5 p-6">
                @if (array_key_exists($order->payment_method, \App\Models\Order::PAYMENT_METHODS))
                    <x-payment-qr :method="$order->payment_method" :amount="\App\Models\Product::peso($order->total)" :reference="$order->reference" class="bg-blush-50 ring-blush-100" />
                @endif

                <ul class="divide-y divide-powder-100 text-sm">
                    @foreach ($order->items as $item)
                        <li class="flex justify-between gap-3 py-2.5">
                            <span><span class="font-bold text-slate-800">{{ $item->product_name }}</span> <span class="text-slate-400">× {{ $item->quantity }}</span>@if ($item->inclusion)<span class="block text-xs text-slate-400">with {{ $item->inclusion }}</span>@endif</span>
                            <span class="font-bold text-slate-800">{{ \App\Models\Product::peso($item->line_total) }}</span>
                        </li>
                    @endforeach
                </ul>
                <x-order-summary :subtotal="$order->subtotal" :shipping-fee="$order->shipping_fee" :show-free-delivery-hint="false" />

                <div class="rounded-2xl bg-powder-50 p-4 text-sm">
                    <p class="font-bold text-slate-800">Deliver to</p>
                    <p class="mt-1 text-slate-600">{{ $order->customer_name }} · {{ $order->phone }}<br>{{ $order->address }}, {{ $order->city }}</p>
                    <p class="mt-2 text-slate-600"><span class="font-bold text-slate-800">Payment:</span> {{ $order->paymentLabel() }}</p>
                </div>
                <a href="{{ route('shop.index') }}" class="btn-primary w-full py-3">Continue shopping</a>
            </div>
        </div>
    </section>
</x-shop-layout>
