<?php

namespace Database\Factories;

use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Payment>
 */
class PaymentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'order_id' => Order::factory(),
            'gateway' => 'midtrans',
            'midtrans_order_id' => 'FORX-'.fake()->unique()->numberBetween(1, 999999),
            'midtrans_transaction_id' => null,
            'snap_token' => null,
            'payment_type' => null,
            'status' => PaymentStatus::Pending,
            'gross_amount' => fake()->numberBetween(50_000, 3_000_000),
            'raw_response' => null,
        ];
    }
}
