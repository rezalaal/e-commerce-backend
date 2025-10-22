<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Product;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{

    protected $model = Product::class; 
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'category_id' => fake()->numberBetween(1,9),
            'title' => fake()->name(),
            'description' => fake()->sentence(20),
            'price' => fake()->numberBetween(100, 900),
            'discount' => fake()->optional()->numberBetween(5, 90)
        ];
    }

    public function configure()
    {
        return $this->afterCreating(function (Product $product) {
            // مسیر فایل‌های نمونه در public/images
            $images = [
                public_path('images/product01.png'),
                public_path('images/product02.png'),
                public_path('images/product03.png'),
                public_path('images/product04.png'),
            ];

            // انتخاب تصادفی یکی از فایل‌ها
            $randomImage = fake()->randomElement($images);

            // افزودن تصویر به مدل با استفاده از Spatie
            $product
                ->addMedia($randomImage)
                ->preservingOriginal()
                ->toMediaCollection('images');
        });
    }
}
