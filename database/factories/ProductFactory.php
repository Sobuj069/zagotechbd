<?php

namespace Database\Factories;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = Str::title(fake()->unique()->words(3, true));
        $price = fake()->numberBetween(2500, 185000);

        return [
            'category_id' => Category::factory(),
            'brand_id' => Brand::factory(),
            'name' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(100, 999),
            'sku' => 'NT-'.Str::upper(fake()->unique()->bothify('???-###')),
            'short_description' => fake()->sentence(),
            'description' => fake()->paragraphs(3, true),
            'specs' => [
                'Warranty' => '1 Year Official Warranty',
                'Condition' => 'Brand New',
            ],
            'price' => $price,
            'compare_price' => fake()->boolean(45) ? $price + fake()->numberBetween(1000, 15000) : null,
            'stock' => fake()->numberBetween(0, 40),
            'warranty' => '1 Year Official Warranty',
            'is_featured' => false,
            'is_active' => true,
        ];
    }

    public function featured(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_featured' => true,
        ]);
    }
}
