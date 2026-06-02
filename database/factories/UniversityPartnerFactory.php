<?php

namespace Database\Factories;

use App\Models\UniversityPartner;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<UniversityPartner>
 */
class UniversityPartnerFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->company().' University',
            'website_url' => fake()->optional()->url(),
            'sort_order' => fake()->unique()->numberBetween(1, 20),
            'is_active' => true,
        ];
    }
}
