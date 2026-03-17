<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = Product::class;

    public function definition()
    {

        return [
            'image' => uniqid('image_', true) . '.jpg',
            'price' => $this->faker->randomFloat(1, 50, 500),
            'name' => $this->faker->word(3),
            'description' => $this->faker->text(100),
        ];
    }
}
