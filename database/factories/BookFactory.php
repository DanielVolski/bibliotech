<?php

namespace Database\Factories;

use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Override;

/**
 * @extends Factory<Book>
 */
class BookFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(),
            'isbn' => fake()->isbn13(),
            'publication_year' => fake()->year(),
            'total_quantity' => 0,
            'available_quantity' => 0
        ];
    }

    #[Override]
    public function configure()
    {
        return $this->afterCreating(function (Book $book) {
            $authors = Author::factory()
                ->count(fake()->numberBetween(1, 3))
                ->create();

            $categories = Category::factory()
                ->count(fake()->numberBetween(1, 3))
                ->create();
            
            $book->authors()->attach($authors);
            $book->categories()->attach($categories);
        });
    }
}
