<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        return [
            'order_number' => 'ORD-'.now()->format('Ymd').'-'.strtoupper($this->faker->unique()->lexify('??????')),
            'user_id' => User::factory(),
            'branch_id' => 1,
            'status' => Order::STATUS_PENDING,
            'subtotal' => $this->faker->randomFloat(2, 50, 500),
            'tax_amount' => $this->faker->randomFloat(2, 5, 50),
            'shipping_amount' => 0,
            'discount_amount' => 0,
            'total_amount' => $this->faker->randomFloat(2, 55, 550),
            'shipping_address_id' => null,
            'billing_address_id' => null,
            'payment_status' => 'pending',
            'payment_method' => 'cod',
            'notes' => null,
        ];
    }

    public function paid(): static
    {
        return $this->state(fn (array $attributes) => [
            'payment_status' => 'paid',
            'status' => Order::STATUS_PROCESSING,
        ]);
    }
}