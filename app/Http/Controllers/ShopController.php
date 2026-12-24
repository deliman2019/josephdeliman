<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShopController extends Controller
{
    public function home(): View
    {
        return view('shop.home', [
            'featuredProducts' => Product::forSale()->with('category')->where('products.is_featured', true)->limit(8)->get(),
            'categories' => Category::query()->withCount(['products' => fn ($query) => $query->where('is_active', true)])->orderBy('sort_order')->get(),
            'labReports' => config('shop.lab_reports', []),
        ]);
    }

    /**
     * Gallery of every certificate of analysis (COA).
     */
    public function coa(): View
    {
        return view('shop.coa', [
            'labReports' => config('shop.lab_reports', []),
        ]);
    }

    /**
     * All products, optionally one category (?category=slug) or a search (?q=).
     */
    public function index(Request $request): View
    {
        $categories = Category::query()->orderBy('sort_order')->get();
        $selectedCategory = $categories->firstWhere('slug', $request->query('category'));
        $search = trim((string) $request->query('q'));

        $products = Product::forSale()
            ->with('category')
            ->when($selectedCategory, fn ($query) => $query->whereBelongsTo($selectedCategory))
            ->when($search !== '', fn ($query) => $query->where('products.name', 'like', "%{$search}%"))
            ->get();

        return view('shop.index', [
            'products' => $products,
            'categories' => $categories,
            'selectedCategory' => $selectedCategory,
            'search' => $search,
        ]);
    }

    public function show(Product $product): View
    {
        abort_unless($product->is_active, 404);

        return view('shop.show', [
            'product' => $product->load('category'),
            'relatedProducts' => Product::forSale()->with('category')->whereBelongsTo($product->category)->whereKeyNot($product->id)->limit(4)->get(),
        ]);
    }
}
