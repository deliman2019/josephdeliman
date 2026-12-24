<x-admin-layout :title="'Order '.$order->reference">
    <a href="{{ route('admin.orders.index') }}" class="text-sm font-bold text-powder-700 hover:text-powder-900">← All orders</a>
    <div class="mt-3 flex flex-wrap items-center gap-3">
        <h1 class="font-display text-2xl font-bold text-powder-900">{{ $order->reference }}</h1>
        <x-status-badge :status="$order->status" />
        <span class="text-sm text-slate-400">{{ $order->created_at->format('M j, Y g:i A') }}</span>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-[1fr_20rem]">
        <div class="card p-5">
            <h2 class="font-display text-lg font-bold text-slate-800">Items</h2>
            <ul class="mt-3 divide-y divide-powder-100 text-sm">
                @foreach ($order->items as $item)
                    <li class="flex justify-between gap-3 py-2.5">
                        <span><span class="font-bold text-slate-800">{{ $item->product_name }}</span> <span class="text-slate-400">× {{ $item->quantity }} @ {{ \App\Models\Product::peso($item->unit_price) }}</span>@if ($item->inclusion)<span class="block text-xs text-slate-400">with {{ $item->inclusion }}</span>@endif</span>
                        <span class="font-bold text-slate-800">{{ \App\Models\Product::peso($item->line_total) }}</span>
                    </li>
                @endforeach
            </ul>
            <div class="mt-3 border-t border-powder-100 pt-3"><x-order-summary :subtotal="$order->subtotal" :shipping-fee="$order->shipping_fee" :show-free-delivery-hint="false" /></div>
        </div>

        <div class="space-y-6">
            @if ($order->status === \App\Models\Order::STATUS_PENDING)
                <div class="card space-y-3 p-5 ring-2 ring-blush-200">
                    <h2 class="font-display text-lg font-bold text-blush-600">Waiting for your confirmation</h2>
                    <p class="text-sm text-slate-600">
                        Check the items and payment, then confirm.
                        @if ($order->email)
                            The buyer will get an email at <span class="font-bold text-slate-800">{{ $order->email }}</span> saying the order will be delivered to their address.
                        @else
                            This order has no email address, so call or text the buyer at {{ $order->phone }}.
                        @endif
                    </p>
                    <form method="POST" action="{{ route('admin.orders.update', $order) }}">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="{{ \App\Models\Order::STATUS_CONFIRMED }}">
                        <button type="submit" class="btn-primary w-full">✓ Confirm order{{ $order->email ? ' & email buyer' : '' }}</button>
                    </form>
                    <form method="POST" action="{{ route('admin.orders.update', $order) }}" onsubmit="return confirm('Cancel order {{ $order->reference }}? The items go back in stock.')">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="{{ \App\Models\Order::STATUS_CANCELLED }}">
                        <button type="submit" class="btn-outline w-full">Cancel order</button>
                    </form>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="card space-y-3 p-5">
                @csrf
                @method('PATCH')
                <label for="status" class="field-label">Status</label>
                <select id="status" name="status" class="field">
                    @foreach (\App\Models\Order::STATUSES as $value => $label)
                        <option value="{{ $value }}" @selected($order->status === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <p class="text-xs text-slate-400">Cancelling puts the items back in stock.</p>
                <button type="submit" class="btn-primary w-full">Update status</button>
            </form>

            <div class="card space-y-2 p-5 text-sm">
                <h2 class="font-display text-lg font-bold text-slate-800">Customer</h2>
                <p class="font-bold text-slate-800">{{ $order->customer_name }}</p>
                <p><a href="tel:{{ preg_replace('/[^0-9+]/', '', $order->phone) }}" class="text-powder-700 hover:underline">{{ $order->phone }}</a>@if ($order->email) · <a href="mailto:{{ $order->email }}" class="text-powder-700 hover:underline">{{ $order->email }}</a>@endif</p>
                <p class="text-slate-600">{{ $order->address }}, {{ $order->city }}</p>
                <p><span class="font-bold text-slate-800">Payment:</span> {{ $order->paymentLabel() }}</p>
                @if ($order->notes)
                    <p class="rounded-xl bg-blush-50 px-3 py-2 whitespace-pre-line text-blush-600">{{ $order->notes }}</p>
                @endif
            </div>
        </div>
    </div>
</x-admin-layout>
