<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        $name = 'Paket '.fake()->words(2, true);

        return [
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(10, 999),
            'category' => Product::CATEGORY_PAKET_WISATA,
            'name' => $name,
            'price' => fake()->randomElement([5000, 100000, 150000, 200000, 250000]),
            'unit_label' => 'pax',
            'capacity' => null,
            'rating' => 4.8,
            'short_description' => fake()->sentence(),
            'description' => fake()->paragraph(),
            'includes' => [
                ['icon' => 'trees', 'label' => 'Area wisata'],
                ['icon' => 'users', 'label' => 'Fasilitas lengkap'],
            ],
            'image_path' => 'images/gurau/hero-gurau.png',
            'is_popular' => false,
            'is_active' => true,
            'sort_order' => 1,
        ];
    }
}
