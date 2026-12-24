<x-mail::message>
# New order waiting for confirmation

**{{ $order->customer_name }}** placed order **{{ $order->reference }}** for **{{ \App\Models\Product::peso($order->total) }}** ({{ $order->paymentLabel() }}).

@include('mail.orders._items')

**Deliver to:** {{ $order->address }}, {{ $order->city }}<br>
**Mobile:** {{ $order->phone }}@if ($order->email) · **Email:** {{ $order->email }}@endif

@if ($order->notes)
**Notes:** {{ $order->notes }}
@endif

<x-mail::button :url="route('admin.orders.show', $order)">
Review and confirm
</x-mail::button>

{{ config('app.name') }}
</x-mail::message>
