<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\UserAddress;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<UserAddress>
 */
class UserAddressFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->customer(),
            'label' => fake()->randomElement(['Rumah Utama', 'Kantor', 'Kost']),
            'recipient_name' => fake()->name(),
            'phone_number' => fake()->phoneNumber(),
            'full_address' => fake()->address(),
            'city' => fake()->city(),
            'postal_code' => fake()->postcode(),
            'notes' => fake()->optional()->sentence(),
            'is_primary' => true,
        ];
    }
}
