<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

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
        return [
            'name' => $this->faker->words(3, true), // Случайное название из 3 слов
            'price' => $this->faker->randomFloat(2, 10, 1000), // Цена от 10 до 1000
            'in_stock' => $this->faker->boolean(80), // 80% шанс, что в наличии
            'rating' => $this->faker->randomFloat(1, 0, 5), // Рейтинг от 0 до 5
            'category_id' => \App\Models\Category::factory(), // Создаст категорию автоматом
        ];
    }
}
