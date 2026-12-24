<x-admin-layout title="Orders">
    <div class="grid gap-4 sm:grid-cols-3">
        <div class="card p-5"><p class="text-xs font-bold tracking-wide text-slate-400 uppercase">Pending orders</p><p class="mt-1 font-display text-3xl font-bold text-blush-500">{{ $statusCounts['pending'] ?? 0 }}</p></div>
        <div class="card p-5"><p class="text-xs font-bold tracking-wide text-slate-400 uppercase">Sales today</p><p class="mt-1 font-display text-3xl font-bold text-powder-800">{{ \App\Models\Product::peso($salesToday) }}</p></div>
        <a href="{{ route('admin.products.index') }}" class="card p-5 hover:ring-powder-300"><p class="text-xs font-bold tracking-wide text-slate-400 uppercase">Low on stock</p><p class="mt-1 font-display text-3xl font-bold text-slate-800">{{ $lowStockCount }} <span class="text-sm font-semibold text-slate-400">products</span></p></a>
    </div>

    <div class="mt-8 flex flex-wrap items-center justify-between gap-3">
        <h1 class="font-display text-2xl font-bold text-powder-900">Orders</h1>
        <nav class="flex flex-wrap gap-2 text-sm font-bold" aria-label="Filter by status">
            <a href="{{ route('admin.orders.index') }}" @class(['rounded-full px-3 py-1.5 ring-1', 'bg-powder-600 text-white ring-powder-600' => ! $status, 'bg-white text-slate-600 ring-powder-100' => $status])>All</a>
            @foreach (\App\Models\Order::STATUSES as $value => $label)
                <a href="{{ route('admin.orders.index', ['status' => $value]) }}" @class(['rounded-full px-3 py-1.5 ring-1', 'bg-powder-600 text-white ring-powder-600' => $status === $value, 'bg-white text-slate-600 ring-powder-100' => $status !== $value])>{{ $label }} <span class="opacity-60">{{ $statusCounts[$value] ?? 0 }}</span></a>
            @endforeach
        </nav>
    </div>

    <div class="card mt-4 overflow-x-auto">
        <table class="w-full min-w-[640px] text-sm">
            <thead class="border-b border-powder-100 text-left text-xs font-bold tracking-wide text-slate-400 uppercase">
                <tr><th class="px-4 py-3">Order</th><th class="px-4 py-3">Customer</th><th class="px-4 py-3">Items</th><th class="px-4 py-3">Payment</th><th class="px-4 py-3 text-right">Total</th><th class="px-4 py-3">Status</th></tr>
            </thead>
            <tbody class="divide-y divide-powder-50">
                @forelse ($orders as $order)
                    <tr @class(['hover:bg-powder-50/60', 'bg-blush-50/60' => $order->status === \App\Models\Order::STATUS_PENDING])>
                        <td class="px-4 py-3"><a href="{{ route('admin.orders.show', $order) }}" class="font-extrabold text-powder-700 hover:underline">{{ $order->reference }}</a><span class="block text-xs text-slate-400">{{ $order->created_at->format('M j, g:i A') }}</span></td>
                        <td class="px-4 py-3"><span class="font-bold text-slate-800">{{ $order->customer_name }}</span><span class="block text-xs text-slate-400">{{ $order->phone }} · {{ $order->city }}</span></td>
                        <td class="px-4 py-3">{{ $order->items_count }}</td>
                        <td class="px-4 py-3">{{ $order->paymentLabel() }}</td>
                        <td class="px-4 py-3 text-right font-extrabold text-slate-800">{{ \App\Models\Product::peso($order->total) }}</td>
                        <td class="px-4 py-3">
                            <x-status-badge :status="$order->status" />
                            @if ($order->status === \App\Models\Order::STATUS_PENDING)
                                <a href="{{ route('admin.orders.show', $order) }}" class="ml-2 text-xs font-extrabold text-blush-600 hover:underline">Review &amp; confirm →</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-12 text-center text-slate-400">No orders yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $orders->links() }}</div>
</x-admin-layout>
