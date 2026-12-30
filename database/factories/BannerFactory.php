<?php

namespace Database\Factories;

use App\Models\Banner;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Banner>
 */
class BannerFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'image' => 'banners/'.fake()->uuid().'.jpg',
            'image_position' => 'center',
            'title' => fake()->sentence(3),
            'badge_text' => fake()->sentence(2),
            'badge_highlight' => 'OPEN NOW',
            'link_url' => null,
            'sort_order' => 0,
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(['is_active' => false]);
    }
}
