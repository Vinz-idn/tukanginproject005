<?php

namespace Database\Factories;

use App\Models\ServiceCategory;
use App\Models\ServiceOffering;
use App\Models\WorkerProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ServiceOffering>
 */
class ServiceOfferingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'worker_profile_id' => WorkerProfile::factory(),
            'service_category_id' => ServiceCategory::factory(),
            'title' => fake()->randomElement(['Perbaikan instalasi', 'Pemasangan baru', 'Perawatan berkala']),
            'description' => fake()->sentence(),
            'base_price' => fake()->numberBetween(90000, 450000),
            'estimated_duration' => fake()->randomElement(['1-2 jam', '2-4 jam', '1 hari']),
            'is_active' => true,
        ];
    }
}
