<?php

namespace Tests\Feature;

use App\Mail\NewOrderReceived;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class CartAndCheckoutTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, string>
     */
    private function deliveryDetails(array $overrides = []): array
    {
        return [
            'customer_name' => 'Maria Santos',
            'phone' => '0917 123 4567',
            'email' => 'maria@example.com',
            'address' => '12 Rizal St., Brgy. Poblacion',
            'city' => 'Davao City',
            'payment_method' => 'gcash',
            ...$overrides,
        ];
    }

    public function test_adding_updating_and_removing_cart_items(): void
    {
        $tr15 = Product::factory()->create(['name' => 'Tr15', 'price' => 1300]);
        $rt10 = Product::factory()->create(['name' => 'Rt10', 'price' => 1200]);

        $this->post(route('cart.store', $tr15), ['quantity' => 2])->assertSessionHas('status', 'Tr15 was added to your cart.');
        $this->post(route('cart.store', $rt10));

        $this->get(route('cart.show'))->assertOk()
            ->assertViewHas('subtotal', 3800)
            ->assertViewHas('shippingFee', 0)
            ->assertSee('Cart')
            ->assertSee('>3<', false);

        $this->patch(route('cart.update', $tr15), ['quantity' => 1]);
        $this->delete(route('cart.destroy', $rt10));

        $this->get(route('cart.show'))->assertViewHas('subtotal', 1300)->assertViewHas('shippingFee', Order::SHIPPING_FEE);
    }

    public function test_the_cart_never_holds_more_than_is_in_stock_or_out_of_stock_items(): void
    {
        $product = Product::factory()->create(['stock' => 2]);
        $soldOut = Product::factory()->outOfStock()->create(['name' => 'Tr60']);

        $this->post(route('cart.store', $product), ['quantity' => 5]);
        $this->post(route('cart.store', $soldOut))->assertSessionHas('error', 'Tr60 is out of stock.');

        $this->get(route('cart.show'))->assertViewHas('lines', fn ($lines) => $lines->count() === 1 && $lines->first()['quantity'] === 2);
    }

    public function test_checkout_places_the_order_at_current_prices_reduces_stock_and_empties_the_cart(): void
    {
        $tr15 = Product::factory()->create(['name' => 'Tr15', 'price' => 1300, 'inclusion' => '6 syringes', 'stock' => 10]);
        $lemon = Product::factory()->create(['name' => 'Lemon Bottle 10ml', 'price' => 800, 'inclusion' => null, 'stock' => 4]);
        $this->post(route('cart.store', $tr15));
        $this->post(route('cart.store', $lemon), ['quantity' => 2]);
        $tr15->update(['price' => 1350]);
        Mail::fake();
        config(['shop.notify_email' => 'orders@jpeps.ph']);

        $response = $this->post(route('checkout.store'), $this->deliveryDetails());

        $order = Order::sole();
        $response->assertRedirect(route('orders.show', $order));
        $this->assertSame(2950, $order->subtotal);
        $this->assertSame(Order::SHIPPING_FEE, $order->shipping_fee);
        $this->assertSame(2950 + Order::SHIPPING_FEE, $order->total);
        $this->assertSame(Order::STATUS_PENDING, $order->status);
        $this->assertSame([['Tr15', '6 syringes', 1350, 1], ['Lemon Bottle 10ml', null, 800, 2]], $order->items()->orderBy('id')->get()->map(fn ($item) => [$item->product_name, $item->inclusion, $item->unit_price, $item->quantity])->all());
        $this->assertSame(9, $tr15->fresh()->stock);
        $this->assertSame(2, $lemon->fresh()->stock);
        Mail::assertSent(NewOrderReceived::class, fn (NewOrderReceived $mail) => $mail->hasTo('orders@jpeps.ph') && $mail->order->is($order));
        (new NewOrderReceived($order))->assertSeeInHtml('Maria Santos')->assertSeeInHtml(route('admin.orders.show', $order));

        $this->get(route('orders.show', $order))->assertOk()->assertSee($order->reference)->assertSee('Pay via GCash')->assertSee('images/gcash-qr.jpg');
        $this->get(route('cart.show'))->assertViewHas('lines', fn ($lines) => $lines->isEmpty());
    }

    public function test_checkout_needs_delivery_details_and_a_cart(): void
    {
        $this->post(route('checkout.store'), $this->deliveryDetails())->assertRedirect(route('cart.show'));
        $this->get(route('checkout.create'))->assertRedirect(route('cart.show'));

        $this->post(route('cart.store', Product::factory()->create()));
        $this->post(route('checkout.store'), $this->deliveryDetails(['customer_name' => '', 'phone' => 'call me', 'email' => '', 'payment_method' => 'crypto']))
            ->assertSessionHasErrors(['customer_name', 'phone' => 'Enter a valid mobile number, e.g. 0917 123 4567.', 'email', 'payment_method']);

        $this->assertSame(0, Order::count());
    }

    public function test_checkout_only_sells_what_is_left_when_stock_ran_low_after_adding_to_cart(): void
    {
        $product = Product::factory()->create(['name' => 'Tr30', 'stock' => 3]);
        $this->post(route('cart.store', $product), ['quantity' => 3]);
        Product::whereKey($product->id)->update(['stock' => 1]);

        $this->post(route('checkout.store'), $this->deliveryDetails());

        $this->assertSame(0, $product->fresh()->stock);
        $this->assertSame(1, Order::sole()->items()->sole()->quantity);
    }

    public function test_an_order_page_is_only_visible_to_the_browser_that_placed_it(): void
    {
        $order = Order::factory()->create();

        $this->get(route('orders.show', $order))->assertNotFound();
    }

    public function test_checkout_offers_gcash_and_bank_qr_codes_but_not_cash_on_delivery(): void
    {
        $product = Product::factory()->create(['price' => 1300, 'stock' => 5]);
        $this->post(route('cart.store', $product));
        Mail::fake();

        $this->get(route('checkout.create'))->assertOk()
            ->assertSee('images/gcash-qr.jpg')
            ->assertSee('images/bdo-qr.jpg')
            ->assertDontSee('value="cod"', false)
            ->assertDontSee('Cash on delivery');

        $this->post(route('checkout.store'), $this->deliveryDetails(['payment_method' => 'cod']))->assertSessionHasErrors('payment_method');
        $this->assertSame(0, Order::count());

        $this->post(route('checkout.store'), $this->deliveryDetails(['payment_method' => 'bank']));

        $this->get(route('orders.show', Order::sole()))->assertOk()->assertSee('images/bdo-qr.jpg')->assertDontSee('images/gcash-qr.jpg');
    }

    public function test_older_cash_on_delivery_orders_keep_their_label(): void
    {
        $this->assertSame('Cash on delivery', Order::factory()->create(['payment_method' => 'cod'])->paymentLabel());
    }

    public function test_older_tiktok_orders_keep_their_label(): void
    {
        $this->assertSame('TikTok', Order::factory()->create(['payment_method' => 'tiktok'])->paymentLabel());
    }

    public function test_customers_can_choose_to_pay_via_maribank_and_see_the_qr(): void
    {
        $product = Product::factory()->create(['price' => 1300, 'stock' => 5]);
        $this->post(route('cart.store', $product));
        Mail::fake();

        $this->get(route('checkout.create'))->assertOk()->assertSee('value="maribank"', false)->assertSee('images/maribank-qr.png')->assertDontSee('value="tiktok"', false);

        $this->post(route('checkout.store'), $this->deliveryDetails(['payment_method' => 'maribank']));

        $order = Order::sole();
        $this->assertSame('maribank', $order->payment_method);
        $this->assertSame('MariBank', $order->paymentLabel());
        $this->get(route('orders.show', $order))->assertOk()
            ->assertSee('Pay via MariBank')
            ->assertSee('images/maribank-qr.png')
            ->assertSee($order->reference);
    }
}
