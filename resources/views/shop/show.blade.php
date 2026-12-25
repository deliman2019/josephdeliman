<x-shop-layout :title="$product->name">
    <section class="mx-auto max-w-6xl px-4 pt-8 sm:px-6">
        <nav class="text-sm text-slate-500" aria-label="Breadcrumb">
            <a href="{{ route('shop.index') }}" class="hover:text-powder-700">Shop</a>
            <span class="mx-1.5">/</span>
            <a href="{{ route('shop.index', ['category' => $product->category->slug]) }}" class="hover:text-powder-700">{{ $product->category->name }}</a>
            <span class="mx-1.5">/</span>
            <span class="font-bold text-slate-700">{{ $product->name }}</span>
        </nav>

        <div class="mt-6 grid gap-8 md:grid-cols-2 md:gap-12">
            <div class="card flex aspect-square items-center justify-center bg-gradient-to-br from-powder-100 via-white to-blush-50 p-10">
                <x-product-image :product="$product" />
            </div>

            <div class="flex flex-col">
                <p class="text-xs font-extrabold tracking-[0.18em] text-powder-600 uppercase">{{ $product->category->name }}</p>
                <h1 class="mt-1 font-display text-4xl font-bold text-powder-900">{{ $product->name }}</h1>
                <p class="mt-4 text-3xl font-extrabold text-powder-800">{{ \App\Models\Product::peso($product->price) }}</p>

                <ul class="mt-6 space-y-2 text-sm">
                    @if ($product->inclusion)
                        <li class="flex items-center gap-2"><span class="flex size-6 items-center justify-center rounded-full bg-blush-100 text-blush-500">✓</span> Comes with {{ $product->inclusion }}</li>
                    @endif
                    <li class="flex items-center gap-2"><span class="flex size-6 items-center justify-center rounded-full bg-blush-100 text-blush-500">✓</span> Pay by GCash, bank transfer (BDO) or MariBank</li>
                    <li class="flex items-center gap-2">
                        @if ($product->isInStock())
                            <span class="flex size-6 items-center justify-center rounded-full bg-powder-100 text-powder-700">●</span>
                            {{ $product->isLowOnStock() ? 'Only '.$product->stock.' left' : 'In stock' }}
                        @else
                            <span class="flex size-6 items-center justify-center rounded-full bg-slate-100 text-slate-500">●</span> Sold out
                        @endif
                    </li>
                </ul>

                @if ($product->description)
                    <div class="mt-6 text-sm leading-relaxed whitespace-pre-line text-slate-600">{{ $product->description }}</div>
                @endif

                <form method="POST" action="{{ route('cart.store', $product) }}" class="mt-8 flex flex-wrap items-end gap-3">
                    @csrf
                    <div>
                        <label for="quantity" class="field-label">Quantity</label>
                        <input id="quantity" type="number" name="quantity" value="1" min="1" max="{{ min($product->stock, \App\Support\Cart::MAX_PER_PRODUCT) ?: 1 }}" class="field w-24 text-center" @disabled(! $product->isInStock())>
                    </div>
                    <button type="submit" class="btn-pink px-8 py-3" @disabled(! $product->isInStock())>
                        {{ $product->isInStock() ? 'Add to cart' : 'Sold out' }}
                    </button>
                </form>
                @error('quantity') <p class="mt-2 text-sm text-blush-600">{{ $message }}</p> @enderror
            </div>
        </div>

        @if ($relatedProducts->isNotEmpty())
            <h2 class="mt-16 font-display text-2xl font-bold text-powder-900">More {{ $product->category->name }} sets</h2>
            <div class="mt-5 grid grid-cols-2 gap-4 sm:gap-6 lg:grid-cols-4">
                @foreach ($relatedProducts as $relatedProduct)
                    <x-product-card :product="$relatedProduct" />
                @endforeach
            </div>
        @endif
    </section>
</x-shop-layout>
