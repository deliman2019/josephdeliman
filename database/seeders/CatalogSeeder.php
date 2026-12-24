<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * The shop's categories and products at the new set prices. Running it again updates
 * names, prices and inclusions but keeps stock, photos and whether a product is shown.
 */
class CatalogSeeder extends Seeder
{
    /**
     * Category name => [vial colour, [[product name, price in pesos, inclusion], ...]].
     *
     * @var array<string, array{0: string, 1: list<array{0: string, 1: int, 2: string|null}>}>
     */
    public const CATALOG = [
        'Tr' => ['#9fd3e0', [
            ['Tr15', 1300, '6 syringes'],
            ['Tr30', 1650, '6 syringes'],
            ['Tr40', 1850, '8 syringes'],
            ['Tr60', 2150, '10 syringes'],
        ]],
        'Rt' => ['#f4b6c8', [
            ['Rt10', 1200, '8 syringes'],
            ['Rt20', 1600, '10 syringes'],
            ['Rt30', 1850, '12 syringes'],
        ]],
        'GHK' => ['#b9c6f0', [
            ['GHK 50', 1200, '20 syringes'],
            ['GHK 100', 1500, '20 syringes'],
        ]],
        'GTT' => ['#bfe6d2', [
            ['GTT Fuan', 1300, '10 syringes'],
        ]],
        '5-Amino-1MQ' => ['#f6d2a8', [
            ['5-Amino-1MQ 50mg', 1300, '20 syringes'],
        ]],
        'Cagri' => ['#d8c6f0', [
            ['Cagri 5mg', 1300, '8 syringes'],
            ['Cagri 10mg', 1500, '8 syringes'],
        ]],
        'Lemon Bottle' => ['#f3e08a', [
            ['Lemon Bottle 10ml', 800, null],
            ['Lemon Bottle 50ml', 1200, null],
        ]],
    ];

    /**
     * Shown in the "Bestsellers" row on the home page.
     *
     * @var list<string>
     */
    public const FEATURED = ['Tr15', 'Rt10', 'GHK 50', 'Lemon Bottle 10ml'];

    public function run(): void
    {
        $categoryOrder = 0;

        foreach (self::CATALOG as $categoryName => [$color, $products]) {
            $category = Category::updateOrCreate(
                ['slug' => Str::slug($categoryName)],
                ['name' => $categoryName, 'accent_color' => $color, 'sort_order' => ++$categoryOrder],
            );

            foreach ($products as $productOrder => [$name, $price, $inclusion]) {
                $product = Product::firstOrNew(['slug' => Str::slug($name)]);

                if (! $product->exists) {
                    $product->fill(['stock' => 50, 'is_active' => true]);
                }

                $product->fill([
                    'category_id' => $category->id,
                    'name' => $name,
                    'inclusion' => $inclusion,
                    'price' => $price,
                    'is_featured' => in_array($name, self::FEATURED, true),
                    'sort_order' => $productOrder + 1,
                ])->save();
            }
        }
    }
}
