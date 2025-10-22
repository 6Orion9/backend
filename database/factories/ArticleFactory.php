<?php

namespace Database\Factories;

use App\Models\Article;
use App\Models\Scategorie;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Article>
 */
class ArticleFactory extends Factory
{
    protected $model = Article::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'product_name' => $this->faker->words(3, true),
            'brand' => $this->faker->randomElement(['Sony', 'Microsoft', 'Nintendo', 'Razer', 'Logitech', 'Corsair', 'SteelSeries', 'HyperX']),
            'model_code' => strtoupper($this->faker->bothify('??-####-??')),
            'stock_quantity' => $this->faker->numberBetween(0, 100),
            'price' => $this->faker->randomFloat(2, 10, 1000),
            'main_image' => $this->faker->imageUrl(400, 300, 'gaming', true),
            'scategorie_id' => Scategorie::factory(),
        ];
    }
}
