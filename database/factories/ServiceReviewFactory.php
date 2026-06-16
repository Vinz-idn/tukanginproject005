<?php

namespace Database\Factories;

use App\Models\ServiceRequest;
use App\Models\ServiceReview;
use App\Models\User;
use App\Models\WorkerProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ServiceReview>
 */
class ServiceReviewFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'service_request_id' => ServiceRequest::factory(),
            'worker_profile_id' => WorkerProfile::factory(),
            'customer_id' => User::factory()->customer(),
            'reviewer_id' => User::factory()->customer(),
            'direction' => ServiceReview::DIRECTION_CUSTOMER_TO_WORKER,
            'rating' => fake()->numberBetween(4, 5),
            'quality_rating' => fake()->numberBetween(4, 5),
            'communication_rating' => fake()->numberBetween(4, 5),
            'timeliness_rating' => fake()->numberBetween(4, 5),
            'attitude_rating' => fake()->numberBetween(4, 5),
            'comment' => fake()->sentence(),
        ];
    }
}
