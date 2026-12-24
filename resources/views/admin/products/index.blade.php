<x-admin-layout title="Products">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="font-display text-2xl font-bold text-powder-900">Products</h1>
        <a href="{{ route('admin.products.create') }}" class="btn-primary">+ Add product</a>
    </div>

    @foreach ($categories as $category)
        <section class="card mt-6 overflow-x-auto">
            <h2 class="flex items-center gap-2 border-b border-powder-100 px-5 py-3 font-display text-lg font-bold text-slate-800"><span class="size-3 rounded-full" style="background: {{ $category->accent_color }}"></span>{{ $category->name }}</h2>
            <table class="w-full min-w-[560px] text-sm">
                <tbody class="divide-y divide-powder-50">
                    @forelse ($category->products as $product)
                        <tr class="hover:bg-powder-50/60">
                            <td class="w-16 px-4 py-2"><span class="block size-12 rounded-xl bg-powder-50 p-1"><x-product-image :product="$product->setRelation('category', $category)" /></span></td>
                            <td class="px-4 py-2"><a href="{{ route('admin.products.edit', $product) }}" class="font-extrabold text-slate-800 hover:text-powder-700">{{ $product->name }}</a><span class="block text-xs text-slate-400">{{ $product->inclusion ? 'with '.$product->inclusion : '—' }}</span></td>
                            <td class="px-4 py-2 font-bold text-powder-800">{{ \App\Models\Product::peso($product->price) }}</td>
                            <td class="px-4 py-2"><span @class(['font-bold', 'text-blush-600' => $product->stock <= \App\Models\Product::LOW_STOCK, 'text-slate-700' => $product->stock > \App\Models\Product::LOW_STOCK])>{{ $product->stock }}</span> <span class="text-xs text-slate-400">in stock</span></td>
                            <td class="px-4 py-2">
                                @if ($product->is_active)
                                    <span class="rounded-full bg-powder-50 px-2.5 py-0.5 text-xs font-bold text-powder-700 ring-1 ring-powder-200">Shown</span>
                                @else
                                    <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-bold text-slate-500 ring-1 ring-slate-200">Hidden</span>
                                @endif
                                @if ($product->is_featured)
                                    <span class="rounded-full bg-blush-50 px-2.5 py-0.5 text-xs font-bold text-blush-600 ring-1 ring-blush-200">Bestseller</span>
                                @endif
                            </td>
                            <td class="px-4 py-2 text-right"><a href="{{ route('admin.products.edit', $product) }}" class="text-sm font-bold text-powder-700 hover:text-powder-900">Edit</a></td>
                        </tr>
                    @empty
                        <tr><td class="px-5 py-6 text-center text-slate-400">No products in this category.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    @endforeach
</x-admin-layout>
