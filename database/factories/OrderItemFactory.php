<?php

namespace Database\Factories;

use App\Models\Book;
use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class OrderItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $price = fake()->randomFloat(2, 5, 100);
        return [
            'order_id' => Order::factory(),
            'book_id' => Book::inRandomOrder()->first()?->id,
            'quantity' => fake()->numberBetween(1, 5),
            'price_at_purchase' => $price,
        ];
    }
}
