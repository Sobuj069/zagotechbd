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
            'placement' => 'hero_slider',
            'badge' => 'Featured',
            'badge_color' => 'green',
            'title' => fake()->words(3, true),
            'cta_label' => 'Shop Now',
            'cta_url' => '/shop',
            'image' => null,
            'sort_order' => 1,
            'is_active' => true,
        ];
    }
}
