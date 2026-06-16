<?php

namespace Database\Factories;

use App\Models\ServiceCategory;
use App\Models\User;
use App\Models\WorkerProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<WorkerProfile>
 */
class WorkerProfileFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->worker(),
            'service_category_id' => ServiceCategory::factory(),
            'bio' => fake()->paragraph(3),
            'service_area' => fake()->randomElement(['Karawang', 'Bekasi', 'Bandung', 'Jakarta Timur']),
            'years_experience' => fake()->numberBetween(1, 15),
            'starting_price' => fake()->numberBetween(75000, 350000),
            'max_active_orders' => fake()->numberBetween(2, 6),
            'rating' => fake()->randomFloat(1, 4.5, 5.0),
            'rating_count' => fake()->numberBetween(10, 120),
            'verification_status' => WorkerProfile::STATUS_VERIFIED,
            'photo_path' => null,
            'gallery' => [],
            'is_featured' => fake()->boolean(35),
        ];
    }
}
