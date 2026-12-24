<?php

namespace App\Models;

use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

/**
 * Something for sale. Prices are whole pesos. "inclusion" is what comes with the set, e.g. "6 syringes".
 * Without an uploaded photo the shop draws a vial in the category's colour.
 */
#[Fillable(['category_id', 'name', 'slug', 'variant', 'inclusion', 'description', 'price', 'stock', 'image_path', 'is_active', 'is_featured', 'sort_order'])]
class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory;

    /**
     * At or below this many in stock the shop shows "Only a few left".
     */
    public const LOW_STOCK = 5;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'stock' => 'integer',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Products customers can see, in the shop's order: by category, then each product's place in it.
     *
     * @param  Builder<Product>  $query
     */
    #[Scope]
    protected function forSale(Builder $query): void
    {
        $query->select('products.*')
            ->join('categories', 'categories.id', '=', 'products.category_id')
            ->where('products.is_active', true)
            ->orderBy('categories.sort_order')
            ->orderBy('products.sort_order')
            ->orderBy('products.name');
    }

    public function isInStock(): bool
    {
        return $this->stock > 0;
    }

    public function isLowOnStock(): bool
    {
        return $this->isInStock() && $this->stock <= self::LOW_STOCK;
    }

    public function imageUrl(): ?string
    {
        return $this->image_path ? Storage::disk('public')->url($this->image_path) : null;
    }

    /**
     * e.g. "₱1,300".
     */
    public static function peso(int $amount): string
    {
        return '₱'.number_format($amount);
    }
}
