<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Database\Seeders\CatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShopTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_catalog_seeder_adds_every_product_at_the_new_set_prices(): void
    {
        $this->seed(CatalogSeeder::class);

        $this->assertSame(15, Product::count());
        $this->assertSame(7, Category::count());
        $this->assertDatabaseHas('products', ['name' => 'Tr60', 'price' => 2150, 'inclusion' => '10 syringes']);
        $this->assertDatabaseHas('products', ['name' => 'GHK 100', 'price' => 1500, 'inclusion' => '20 syringes']);
        $this->assertDatabaseHas('products', ['name' => 'Lemon Bottle 10ml', 'price' => 800, 'inclusion' => null]);
    }

    public function test_running_the_catalog_seeder_again_keeps_stock_and_hidden_products(): void
    {
        $this->seed(CatalogSeeder::class);
        Product::firstWhere('name', 'Tr15')->update(['stock' => 3, 'is_active' => false, 'price' => 999]);

        $this->seed(CatalogSeeder::class);

        $product = Product::firstWhere('name', 'Tr15');
        $this->assertSame(15, Product::count());
        $this->assertSame(3, $product->stock);
        $this->assertFalse($product->is_active);
        $this->assertSame(1300, $product->price);
    }

    public function test_home_page_shows_bestsellers_and_categories(): void
    {
        $this->seed(CatalogSeeder::class);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Bestsellers')
            ->assertSeeInOrder(['Tr15', 'Rt10', 'GHK 50', 'Lemon Bottle 10ml'])
            ->assertSee('₱1,300');
    }

    public function test_home_page_shows_coas_with_verify_keys(): void
    {
        $this->seed(CatalogSeeder::class);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('COA')
            ->assertSee('images/coa/tirzepatide-15-janoshik.jpg', false)
            ->assertSee('99.948%')
            ->assertSee('YARGXM1TR9DE');
    }

    public function test_coa_page_shows_every_report_in_a_gallery(): void
    {
        $response = $this->get(route('coa'))->assertOk()->assertSee('Certificates of Analysis (COA)')->assertSee('id="coa-viewer"', false);

        foreach (config('shop.lab_reports') as $report) {
            $response->assertSee('images/coa/'.$report['image'], false);
        }
    }

    public function test_shop_lists_shown_products_and_filters_by_category_and_search(): void
    {
        $this->seed(CatalogSeeder::class);
        Product::firstWhere('name', 'Tr60')->update(['is_active' => false]);

        $this->get(route('shop.index'))->assertOk()->assertSee('Tr15')->assertSee('Lemon Bottle 50ml')->assertDontSee('Tr60');

        $this->get(route('shop.index', ['category' => 'rt']))->assertOk()
            ->assertViewHas('products', fn ($products) => $products->pluck('name')->all() === ['Rt10', 'Rt20', 'Rt30']);

        $this->get(route('shop.index', ['q' => 'cagri']))->assertOk()
            ->assertViewHas('products', fn ($products) => $products->pluck('name')->all() === ['Cagri 5mg', 'Cagri 10mg']);
    }

    public function test_product_page_shows_price_inclusion_and_a_vial_picture_without_a_photo(): void
    {
        $product = Product::factory()->create(['name' => 'Tr40', 'slug' => 'tr40', 'price' => 1850, 'inclusion' => '8 syringes']);

        $this->get(route('shop.show', $product))
            ->assertOk()
            ->assertSee('₱1,850')
            ->assertSee('Comes with 8 syringes')
            ->assertSee('aria-label="Tr40 vial"', false);
    }

    public function test_hidden_products_cannot_be_opened(): void
    {
        $product = Product::factory()->hidden()->create();

        $this->get(route('shop.show', $product))->assertNotFound();
    }
}
