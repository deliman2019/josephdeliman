<x-mail::message>
# Your order is confirmed!

Hi {{ \Illuminate\Support\Str::before($order->customer_name, ' ') ?: $order->customer_name }},

Good news: we confirmed your order **{{ $order->reference }}** and are preparing it. It will be delivered to:

<x-mail::panel>
**{{ $order->customer_name }}** · {{ $order->phone }}<br>
{{ $order->address }}, {{ $order->city }}
</x-mail::panel>

@include('mail.orders._items')

@if ($order->payment_method === 'cod')
Please prepare **{{ \App\Models\Product::peso($order->total) }}** for cash on delivery.
@elseif ($order->payment_method === 'gcash')
If you haven't yet, please send **{{ \App\Models\Product::peso($order->total) }}** by GCash using the QR code below, with **{{ $order->reference }}** as the message.

<img src="{{ asset('images/gcash-qr.jpg') }}" alt="GCash QR code" width="200">
@elseif ($order->payment_method === 'maribank')
If you haven't yet, please pay **{{ \App\Models\Product::peso($order->total) }}** by InstaPay using the MariBank QR code below, with **{{ $order->reference }}** as the reference.

<img src="{{ asset('images/maribank-qr.png') }}" alt="MariBank InstaPay QR code" width="200">
@elseif ($order->payment_method === 'tiktok')
If you haven't yet, please pay **{{ \App\Models\Product::peso($order->total) }}** through our TikTok shop **Jpeppies Cebu** and send us your order number **{{ $order->reference }}** there.

<img src="{{ asset('images/tiktok-qr.png') }}" alt="TikTok QR code for Jpeppies Cebu" width="200">
@else
If you haven't yet, please pay **{{ \App\Models\Product::peso($order->total) }}** by bank transfer using the BDO InstaPay QR code below, with **{{ $order->reference }}** as the reference.

<img src="{{ asset('images/bdo-qr.jpg') }}" alt="BDO InstaPay QR code" width="200">
@endif

@if (config('shop.contact_phone'))
Questions? Call or text us at {{ config('shop.contact_phone') }} or reply to this email.
@else
Questions? Email us at {{ config('shop.contact_email') }} or reply to this email.
@endif

Thank you for shopping with us!<br>
{{ config('app.name') }}
</x-mail::message>
