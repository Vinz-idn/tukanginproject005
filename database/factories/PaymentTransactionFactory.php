<?php

namespace Database\Factories;

use App\Models\PaymentTransaction;
use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PaymentTransaction>
 */
class PaymentTransactionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'order_id' => 'ORDER-'.fake()->unique()->numerify('######'),
            'service_request_id' => ServiceRequest::factory(),
            'user_id' => User::factory()->customer(),
            'amount' => fake()->numberBetween(10000, 900000),
            'status' => fake()->randomElement([
                PaymentTransaction::STATUS_PENDING,
                PaymentTransaction::STATUS_PAID,
                PaymentTransaction::STATUS_FAILED,
            ]),
            'payment_type' => fake()->randomElement(['bank_transfer', 'qris', 'credit_card']),
            'transaction_id' => fake()->uuid(),
            'payload' => ['source' => 'factory'],
        ];
    }
}
