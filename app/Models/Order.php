<?php

namespace App\Models;

use Database\Factories\OrderFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

/**
 * A customer's checkout. Amounts are whole pesos, copied when the order was placed.
 */
#[Fillable(['reference', 'customer_name', 'phone', 'email', 'address', 'city', 'payment_method', 'notes', 'subtotal', 'shipping_fee', 'total', 'status'])]
class Order extends Model
{
    /** @use HasFactory<OrderFactory> */
    use HasFactory;

    public const STATUS_PENDING = 'pending';

    public const STATUS_CONFIRMED = 'confirmed';

    public const STATUS_SHIPPED = 'shipped';

    public const STATUS_COMPLETED = 'completed';

    public const STATUS_CANCELLED = 'cancelled';

    /**
     * @var array<string, string>
     */
    public const STATUSES = [
        self::STATUS_PENDING => 'Pending',
        self::STATUS_CONFIRMED => 'Confirmed',
        self::STATUS_SHIPPED => 'Shipped',
        self::STATUS_COMPLETED => 'Completed',
        self::STATUS_CANCELLED => 'Cancelled',
    ];

    /**
     * @var array<string, string>
     */
    public const PAYMENT_METHODS = [
        'gcash' => 'GCash',
        'bank' => 'Bank transfer',
        'maribank' => 'MariBank',
    ];

    /**
     * Methods customers can no longer pick, kept so older orders still read correctly.
     *
     * @var array<string, string>
     */
    public const RETIRED_PAYMENT_METHODS = [
        'cod' => 'Cash on delivery',
        'tiktok' => 'TikTok',
    ];

    /**
     * Flat delivery fee, waived from FREE_SHIPPING_FROM.
     */
    public const SHIPPING_FEE = 150;

    public const FREE_SHIPPING_FROM = 3000;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'subtotal' => 'integer',
            'shipping_fee' => 'integer',
            'total' => 'integer',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'reference';
    }

    /**
     * @return HasMany<OrderItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public static function shippingFeeFor(int $subtotal): int
    {
        return $subtotal === 0 || $subtotal >= self::FREE_SHIPPING_FROM ? 0 : self::SHIPPING_FEE;
    }

    /**
     * A short, hard-to-guess reference for the customer, e.g. "JP-7K2Q9XHA".
     */
    public static function newReference(): string
    {
        do {
            $reference = 'JP-'.Str::upper(Str::random(8));
        } while (self::where('reference', $reference)->exists());

        return $reference;
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function paymentLabel(): string
    {
        return self::PAYMENT_METHODS[$this->payment_method]
            ?? self::RETIRED_PAYMENT_METHODS[$this->payment_method]
            ?? $this->payment_method;
    }
}
