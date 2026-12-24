<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        return view('admin.products.index', [
            'categories' => Category::query()->with(['products' => fn ($query) => $query->orderBy('sort_order')->orderBy('name')])->orderBy('sort_order')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.products.form', ['product' => new Product(['is_active' => true, 'stock' => 0]), 'categories' => Category::orderBy('sort_order')->get()]);
    }

    public function store(SaveProductRequest $request): RedirectResponse
    {
        $product = Product::create($this->attributes($request));

        return to_route('admin.products.index')->with('status', "{$product->name} was added.");
    }

    public function edit(Product $product): View
    {
        return view('admin.products.form', ['product' => $product, 'categories' => Category::orderBy('sort_order')->get()]);
    }

    public function update(SaveProductRequest $request, Product $product): RedirectResponse
    {
        $product->update($this->attributes($request, $product));

        return to_route('admin.products.index')->with('status', "{$product->name} was saved.");
    }

    /**
     * @return array<string, mixed>
     */
    private function attributes(SaveProductRequest $request, ?Product $product = null): array
    {
        $attributes = [
            ...$request->safe()->except(['image', 'remove_image']),
            'is_active' => $request->boolean('is_active'),
            'is_featured' => $request->boolean('is_featured'),
            'sort_order' => (int) $request->input('sort_order', 0),
        ];

        if ($request->hasFile('image') || $request->boolean('remove_image')) {
            if ($product?->image_path) {
                Storage::disk('public')->delete($product->image_path);
            }

            $attributes['image_path'] = $request->hasFile('image') ? $request->file('image')->store('products', 'public') : null;
        }

        return $attributes;
    }
}
