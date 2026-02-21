<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Book;
use App\Models\CartItem;
use App\Models\Favorite;
use App\Models\Genre;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Сначала базовые сущности
        User::factory()->count(10)->create();
        User::factory()->admin()->create([
            'name' => 'Admin User',
            'email' => 'admin@smartbook.ru',
            'password' => bcrypt('admin123'),
        ]);

        Author::factory()->count(10)->create();
        Genre::factory()->count(15)->create();

        // Книги (после авторов и жанров)
        Book::factory()->count(50)->create()->each(function ($book) {
            $genres = Genre::inRandomOrder()->limit(rand(1, 4))->pluck('id');
            $book->genres()->attach($genres);
        });

        // Теперь зависимые сущности (используют существующих пользователей и книги)
        Review::factory()->count(20)->create();
        Favorite::factory()->count(20)->create();
        CartItem::factory()->count(10)->create();

        Order::factory()->count(30)->create()->each(function ($order) {
            OrderItem::factory()->count(rand(1, 6))->create([
                'order_id' => $order->id,
            ]);
        });

    }
}
