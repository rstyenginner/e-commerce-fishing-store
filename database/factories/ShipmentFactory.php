<?php

namespace Database\Factories;

use App\Enums\ShipmentStatus;
use App\Models\Order;
use App\Models\Shipment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Shipment>
 */
class ShipmentFactory extends Factory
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
            'courier' => 'jne',
            'courier_service' => 'REG',
            'service_description' => 'Layanan Reguler',
            'cost' => fake()->numberBetween(10_000, 50_000),
            'etd' => '2-3 hari',
            'tracking_number' => null,
            'status' => ShipmentStatus::Pending,
        ];
    }
}
