@props(['subtotal', 'shippingFee', 'showFreeDeliveryHint' => true])
@php($peso = fn (int $amount) => \App\Models\Product::peso($amount))
<dl class="space-y-2 text-sm">
    <div class="flex justify-between"><dt class="text-slate-500">Subtotal</dt><dd class="font-bold text-slate-800">{{ $peso($subtotal) }}</dd></div>
    <div class="flex justify-between">
        <dt class="text-slate-500">Delivery</dt>
        <dd class="font-bold text-slate-800">{{ $shippingFee === 0 ? 'Free' : $peso($shippingFee) }}</dd>
    </div>
    @if ($showFreeDeliveryHint && $shippingFee > 0)
        <p class="rounded-xl bg-blush-50 px-3 py-2 text-xs font-semibold text-blush-600">Add {{ $peso(\App\Models\Order::FREE_SHIPPING_FROM - $subtotal) }} more for free delivery.</p>
    @endif
    <div class="flex justify-between border-t border-powder-100 pt-3 text-base"><dt class="font-bold text-slate-800">Total</dt><dd class="font-extrabold text-powder-800">{{ $peso($subtotal + $shippingFee) }}</dd></div>
</dl>
