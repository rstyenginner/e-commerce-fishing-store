<?php

namespace Database\Factories;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $subtotal = fake()->numberBetween(50_000, 3_000_000);
        $shipping = fake()->numberBetween(10_000, 50_000);

        return [
            'order_number' => 'FORX-'.now()->format('Ymd').'-'.fake()->unique()->numberBetween(1, 99999),
            'user_id' => User::factory(),
            'status' => OrderStatus::PendingPayment,
            'subtotal_amount' => $subtotal,
            'shipping_cost' => $shipping,
            'total_amount' => $subtotal + $shipping,
            'address_id' => null,
            'recipient_name' => fake()->name(),
            'phone' => fake()->numerify('08##########'),
            'province_name' => fake()->state(),
            'city_name' => fake()->city(),
            'subdistrict_name' => null,
            'postal_code' => fake()->numerify('#####'),
            'address_line' => fake()->address(),
            'notes' => null,
        ];
    }
}
