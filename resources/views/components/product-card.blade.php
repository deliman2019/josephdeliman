@props(['product'])
<article class="card group flex flex-col overflow-hidden transition hover:-translate-y-0.5 hover:shadow-md hover:shadow-powder-200/60">
    <a href="{{ route('shop.show', $product) }}" class="relative block aspect-[5/6] bg-gradient-to-b from-powder-50 to-white p-6">
        <x-product-image :product="$product" class="transition duration-300 group-hover:scale-105" />
        @if (! $product->isInStock())
            <span class="absolute top-3 left-3 rounded-full bg-slate-700 px-2.5 py-1 text-[11px] font-bold text-white">Sold out</span>
        @elseif ($product->isLowOnStock())
            <span class="absolute top-3 left-3 rounded-full bg-blush-400 px-2.5 py-1 text-[11px] font-bold text-white">Only a few left</span>
        @endif
    </a>
    <div class="flex flex-1 flex-col gap-1 p-4 pt-3">
        <p class="text-[11px] font-extrabold tracking-[0.15em] text-powder-600 uppercase">{{ $product->category->name }}</p>
        <h3 class="font-display text-lg font-bold text-slate-800"><a href="{{ route('shop.show', $product) }}" class="hover:text-powder-700">{{ $product->name }}</a></h3>
        @if ($product->inclusion)
            <p class="text-xs text-slate-500">with {{ $product->inclusion }}</p>
        @endif
        <p class="mt-auto pt-2 text-lg font-extrabold text-powder-800">{{ \App\Models\Product::peso($product->price) }}</p>
        <form method="POST" action="{{ route('cart.store', $product) }}" class="pt-3">
            @csrf
            @if ($product->isInStock())
                <button type="submit" class="flex w-full items-center justify-center gap-1.5 rounded-full bg-blush-400 px-3 py-2.5 text-[13px] font-bold whitespace-nowrap sm:gap-2 sm:text-sm text-white shadow-sm shadow-blush-400/30 transition hover:bg-blush-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blush-500 active:scale-[0.98]" aria-label="Add {{ $product->name }} to cart">
                    <svg class="hidden size-4.5 shrink-0 min-[400px]:block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 4h2l2.4 11.2a2 2 0 0 0 2 1.6h7.7a2 2 0 0 0 2-1.5L21 8H6.2M10 21a1 1 0 1 0 0-2 1 1 0 0 0 0 2Zm8 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z"/></svg>
                    Add to cart
                </button>
            @else
                <button type="button" disabled class="w-full cursor-not-allowed rounded-full bg-slate-100 px-4 py-2.5 text-sm font-bold text-slate-400">Sold out</button>
            @endif
        </form>
    </div>
</article>
