<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone_number' => fake()->phoneNumber(),
            'photo_path' => null,
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'customer_rating' => 5.0,
            'customer_rating_count' => 0,
            'user_type' => User::TYPE_CUSTOMER,
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'user_type' => User::TYPE_ADMIN,
        ]);
    }

    public function customer(): static
    {
        return $this->state(fn (array $attributes) => [
            'user_type' => User::TYPE_CUSTOMER,
        ]);
    }

    public function worker(): static
    {
        return $this->state(fn (array $attributes) => [
            'user_type' => User::TYPE_WORKER,
        ]);
    }
}
