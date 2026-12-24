<x-shop-layout :title="$selectedCategory?->name ?? 'Shop'">
    <section class="mx-auto max-w-6xl px-4 pt-10 sm:px-6">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="font-display text-3xl font-bold text-powder-900">{{ $selectedCategory?->name ?? 'All sets' }}</h1>
                <p class="mt-1 text-sm text-slate-500">{{ $products->count() }} {{ \Illuminate\Support\Str::plural('product', $products->count()) }}{{ $search !== '' ? ' matching “'.$search.'”' : '' }}</p>
            </div>
            <form method="GET" action="{{ route('shop.index') }}" class="w-full sm:w-72" role="search">
                @if ($selectedCategory)
                    <input type="hidden" name="category" value="{{ $selectedCategory->slug }}">
                @endif
                <label for="q" class="sr-only">Search products</label>
                <input id="q" type="search" name="q" value="{{ $search }}" placeholder="Search e.g. Tr30" class="field rounded-full">
            </form>
        </div>

        <nav class="mt-6 flex flex-wrap gap-2" aria-label="Categories">
            <a href="{{ route('shop.index', array_filter(['q' => $search])) }}" @class([
                'rounded-full px-4 py-2 text-sm font-bold ring-1 transition',
                'bg-powder-600 text-white ring-powder-600' => ! $selectedCategory,
                'bg-white text-slate-600 ring-powder-100 hover:ring-powder-300' => $selectedCategory,
            ])>All</a>
            @foreach ($categories as $category)
                <a href="{{ route('shop.index', array_filter(['category' => $category->slug, 'q' => $search])) }}" @class([
                    'flex items-center gap-2 rounded-full px-4 py-2 text-sm font-bold ring-1 transition',
                    'bg-powder-600 text-white ring-powder-600' => $selectedCategory?->is($category),
                    'bg-white text-slate-600 ring-powder-100 hover:ring-powder-300' => ! $selectedCategory?->is($category),
                ])>
                    <span class="size-2.5 rounded-full ring-1 ring-white" style="background: {{ $category->accent_color }}"></span>
                    {{ $category->name }}
                </a>
            @endforeach
        </nav>

        @if ($products->isEmpty())
            <div class="card mt-8 p-12 text-center">
                <p class="font-display text-xl font-bold text-slate-800">No products found</p>
                <p class="mt-1 text-sm text-slate-500">Try another search or <a href="{{ route('shop.index') }}" class="font-bold text-powder-700 underline">see all sets</a>.</p>
            </div>
        @else
            <div class="mt-8 grid grid-cols-2 gap-4 sm:gap-6 md:grid-cols-3 lg:grid-cols-4">
                @foreach ($products as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
        @endif
    </section>
</x-shop-layout>
