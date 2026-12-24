<?php

namespace App\Support;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Contracts\Session\Session;
use Illuminate\Support\Collection;

/**
 * The shopping cart, kept in the visitor's session as [product id => quantity].
 * Products that are hidden or deleted drop out of it; quantities never exceed stock.
 */
class Cart
{
    private const SESSION_KEY = 'cart';

    public const MAX_PER_PRODUCT = 20;

    public function __construct(private Session $session) {}

    /**
     * @return Collection<int, array{product: Product, quantity: int, line_total: int}>
     */
    public function lines(): Collection
    {
        $quantities = $this->quantities();

        if ($quantities === []) {
            return collect();
        }

        $products = Product::query()->with('category')->where('is_active', true)->whereIn('id', array_keys($quantities))->get()->keyBy('id');

        return collect($quantities)
            ->filter(fn (int $quantity, int $productId): bool => $products->has($productId))
            ->map(function (int $quantity, int $productId) use ($products): array {
                $product = $products[$productId];
                $quantity = min($quantity, max($product->stock, 0));

                return ['product' => $product, 'quantity' => $quantity, 'line_total' => $product->price * $quantity];
            })
            ->filter(fn (array $line): bool => $line['quantity'] > 0)
            ->values();
    }

    public function add(Product $product, int $quantity = 1): void
    {
        $quantities = $this->quantities();
        $quantities[$product->id] = $this->limit($product, ($quantities[$product->id] ?? 0) + $quantity);
        $this->save($quantities);
    }

    public function update(Product $product, int $quantity): void
    {
        $quantities = $this->quantities();

        if ($quantity <= 0) {
            unset($quantities[$product->id]);
        } else {
            $quantities[$product->id] = $this->limit($product, $quantity);
        }

        $this->save($quantities);
    }

    public function remove(Product $product): void
    {
        $this->update($product, 0);
    }

    public function clear(): void
    {
        $this->session->forget(self::SESSION_KEY);
    }

    public function count(): int
    {
        return (int) $this->lines()->sum('quantity');
    }

    public function subtotal(): int
    {
        return (int) $this->lines()->sum('line_total');
    }

    public function shippingFee(): int
    {
        return Order::shippingFeeFor($this->subtotal());
    }

    public function isEmpty(): bool
    {
        return $this->lines()->isEmpty();
    }

    private function limit(Product $product, int $quantity): int
    {
        return max(0, min($quantity, $product->stock, self::MAX_PER_PRODUCT));
    }

    /**
     * @return array<int, int>
     */
    private function quantities(): array
    {
        return array_map('intval', (array) $this->session->get(self::SESSION_KEY, []));
    }

    /**
     * @param  array<int, int>  $quantities
     */
    private function save(array $quantities): void
    {
        $this->session->put(self::SESSION_KEY, array_filter($quantities));
    }
}
