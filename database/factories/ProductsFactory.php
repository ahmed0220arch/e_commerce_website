<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Products>
 */
class ProductsFactory extends Factory
{
    private static $images = [
        '1763674491.png',
        '1763676637.png',
        '1763676669.png',
        '1763676682.png',
        '1763676698.png',
        '1763730063.png',
        '1763730096.png',
        '1763730128.png',
        '1763730160.png',
        '1763730194.png',
        '1763730228.png',
        '1763730306.png',
        '1763730372.png',
        '1763730408.png',
        '1763730451.png',
        '1763730489.png',
        '1763730530.png',
    ];

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'category_id' => \App\Models\Category::factory(),
            'image' => self::$images[array_rand(self::$images)],
            'title' => fake()->sentence(3),
            'description' => fake()->paragraph(),
            'price' => fake()->numberBetween(10, 1000),
            'discount_price' => fake()->numberBetween(5, 500),
            'Qty' => fake()->numberBetween(1, 100),
        ];
    }
}
