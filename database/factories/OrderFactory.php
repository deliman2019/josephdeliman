<?php

namespace Database\Factories;

use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'reference' => Order::newReference(),
            'customer_name' => fake()->name(),
            'phone' => '09171234567',
            'email' => fake()->safeEmail(),
            'address' => fake()->streetAddress(),
            'city' => 'Davao City',
            'payment_method' => 'gcash',
            'notes' => null,
            'subtotal' => 1300,
            'shipping_fee' => Order::SHIPPING_FEE,
            'total' => 1300 + Order::SHIPPING_FEE,
            'status' => Order::STATUS_PENDING,
        ];
    }
}
