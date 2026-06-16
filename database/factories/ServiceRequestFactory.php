<?php

namespace Database\Factories;

use App\Models\ServiceCategory;
use App\Models\ServiceRequest;
use App\Models\User;
use App\Models\WorkerProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ServiceRequest>
 */
class ServiceRequestFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'customer_id' => User::factory()->customer(),
            'user_address_id' => null,
            'worker_profile_id' => WorkerProfile::factory(),
            'service_category_id' => ServiceCategory::factory(),
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(2),
            'location' => fake()->city(),
            'service_date' => now()->addDays(fake()->numberBetween(1, 10))->toDateString(),
            'budget_estimate' => fake()->numberBetween(100000, 800000),
            'payment_method' => fake()->randomElement(ServiceRequest::paymentMethods()),
            'payment_status' => ServiceRequest::PAYMENT_STATUS_PENDING,
            'cancellation_reason' => null,
            'cancelled_by' => null,
            'status' => fake()->randomElement(ServiceRequest::statuses()),
        ];
    }
}
