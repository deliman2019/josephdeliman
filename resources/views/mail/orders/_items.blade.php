<x-mail::table>
| Item | Qty | Amount |
|:-----|:---:|-------:|
@foreach ($order->items as $item)
| {{ $item->product_name }}{{ $item->inclusion ? ' (with '.$item->inclusion.')' : '' }} | {{ $item->quantity }} | {{ \App\Models\Product::peso($item->line_total) }} |
@endforeach
| Delivery | | {{ $order->shipping_fee === 0 ? 'Free' : \App\Models\Product::peso($order->shipping_fee) }} |
| **Total** | | **{{ \App\Models\Product::peso($order->total) }}** |
</x-mail::table>
