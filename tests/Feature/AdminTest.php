<?php

namespace Tests\Feature;

use App\Mail\OrderConfirmed;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_admins_sign_in_and_customers_cannot(): void
    {
        $admin = User::factory()->admin()->create(['email' => 'admin@jpeps.ph']);
        $customer = User::factory()->create(['email' => 'customer@example.com']);

        $this->get(route('admin.orders.index'))->assertRedirect(route('admin.login'));

        $this->post(route('admin.login.store'), ['email' => 'customer@example.com', 'password' => 'password'])
            ->assertSessionHasErrors(['email' => 'These details do not match an admin account.']);
        $this->assertGuest();

        $this->post(route('admin.login.store'), ['email' => 'admin@jpeps.ph', 'password' => 'password'])
            ->assertRedirect(route('admin.orders.index'));
        $this->assertAuthenticatedAs($admin);

        $this->actingAs($customer)->get(route('admin.products.index'))->assertForbidden();
    }

    public function test_admin_updates_a_products_price_stock_and_photo(): void
    {
        Storage::fake('public');
        $product = Product::factory()->create(['name' => 'Tr15', 'price' => 1300, 'stock' => 50]);

        $this->actingAs(User::factory()->admin()->create())
            ->put(route('admin.products.update', $product), [
                'category_id' => $product->category_id,
                'name' => 'Tr15',
                'inclusion' => '6 syringes',
                'price' => 1250,
                'stock' => 12,
                'is_active' => '1',
                'image' => UploadedFile::fake()->image('tr15.png'),
            ])
            ->assertRedirect(route('admin.products.index'));

        $product->refresh();
        $this->assertSame(1250, $product->price);
        $this->assertSame(12, $product->stock);
        $this->assertFalse($product->is_featured);
        Storage::disk('public')->assertExists($product->image_path);
    }

    public function test_admin_adds_a_product_and_names_must_be_unique(): void
    {
        $category = Category::factory()->create();
        Product::factory()->create(['name' => 'Tr15', 'slug' => 'tr15']);
        $admin = User::factory()->admin()->create();
        $details = ['category_id' => $category->id, 'price' => 1400, 'stock' => 5, 'is_active' => '1'];

        $this->actingAs($admin)->post(route('admin.products.store'), [...$details, 'name' => 'tr15'])
            ->assertSessionHasErrors(['slug' => 'Another product already has this name.']);

        $this->actingAs($admin)->post(route('admin.products.store'), [...$details, 'name' => 'Tr80'])->assertRedirect(route('admin.products.index'));
        $this->assertDatabaseHas('products', ['name' => 'Tr80', 'slug' => 'tr80', 'price' => 1400]);
    }

    public function test_confirming_a_pending_order_emails_the_buyer(): void
    {
        Mail::fake();
        $order = Order::factory()->create(['email' => 'maria@example.com']);
        OrderItem::factory()->for($order)->create();
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get(route('admin.orders.show', $order))->assertOk()->assertSee('Confirm order &amp; email buyer', false);

        $this->actingAs($admin)->patch(route('admin.orders.update', $order), ['status' => Order::STATUS_CONFIRMED])
            ->assertSessionHas('status', "Order {$order->reference} is now Confirmed. A confirmation email was sent to maria@example.com.");

        Mail::assertSent(OrderConfirmed::class, fn (OrderConfirmed $mail) => $mail->hasTo('maria@example.com') && $mail->order->is($order));
        (new OrderConfirmed($order))->assertSeeInHtml($order->reference)->assertSeeInHtml($order->address);

        $this->actingAs($admin)->patch(route('admin.orders.update', $order), ['status' => Order::STATUS_SHIPPED]);
        Mail::assertSentCount(1);
    }

    public function test_admins_see_how_many_orders_are_pending(): void
    {
        Order::factory()->count(2)->create();
        $latest = Order::factory()->create();
        Order::factory()->create(['status' => Order::STATUS_CONFIRMED]);

        $this->getJson(route('admin.orders.pending'))->assertUnauthorized();
        $this->actingAs(User::factory()->create())->getJson(route('admin.orders.pending'))->assertForbidden();

        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)->getJson(route('admin.orders.pending'))->assertExactJson(['count' => 3, 'latestId' => $latest->id]);
        $this->actingAs($admin)->get(route('admin.products.index'))->assertSee('3 orders waiting for your confirmation');
    }

    public function test_cancelling_an_order_returns_its_items_to_stock(): void
    {
        Mail::fake();
        $product = Product::factory()->create(['stock' => 5]);
        $order = Order::factory()->create();
        OrderItem::factory()->for($order)->for($product)->create(['quantity' => 2]);
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get(route('admin.orders.index'))->assertOk()->assertSee($order->reference);
        $this->actingAs($admin)->get(route('admin.orders.show', $order))->assertOk()->assertSee($order->customer_name);

        $this->actingAs($admin)->patch(route('admin.orders.update', $order), ['status' => Order::STATUS_CANCELLED])
            ->assertSessionHas('status', "Order {$order->reference} is now Cancelled.");
        $this->assertSame(7, $product->fresh()->stock);

        $this->actingAs($admin)->patch(route('admin.orders.update', $order), ['status' => Order::STATUS_CONFIRMED]);
        $this->assertSame(5, $product->fresh()->stock);
        Mail::assertNothingSent();

        $this->actingAs($admin)->patch(route('admin.orders.update', $order), ['status' => 'lost'])->assertSessionHasErrors('status');
    }
}
