<?php

namespace Database\Factories;

use App\Models\Branch;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Branch>
 */
class BranchFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->city().' Showroom',
            'address' => fake()->streetAddress(),
            'phone' => '09612-'.fake()->numerify('######'),
            'map_url' => null,
            'sort_order' => 1,
            'is_active' => true,
        ];
    }
}
