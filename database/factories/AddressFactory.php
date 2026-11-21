<?php

namespace Database\Factories;

use App\Models\Address;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Address>
 */
class AddressFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'label' => 'Rumah',
            'recipient_name' => fake()->name(),
            'phone' => fake()->numerify('08##########'),
            'province_id' => (string) fake()->numberBetween(1, 34),
            'province_name' => fake()->state(),
            'city_id' => (string) fake()->numberBetween(1, 500),
            'city_name' => fake()->city(),
            'subdistrict_id' => null,
            'subdistrict_name' => null,
            'postal_code' => fake()->numerify('#####'),
            'address_line' => fake()->address(),
            'is_default' => true,
        ];
    }
}
