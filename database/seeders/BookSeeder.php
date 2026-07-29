<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Book;
class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Book::insert([
            [
                'title' => 'Harry Potter',
                'author_id' => 1,
                'category' => 'Fantasy',
                'price' => 29.99,
                'available' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => '1984',
                'author_id' => 2,
                'category' => 'Dystopian',
                'price' => 19.99,
                'available' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'The Alchemist',
                'author_id' => 3,
                'category' => 'Novel',
                'price' => 15.50,
                'available' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'The Da Vinci Code',
                'author_id' => 4,
                'category' => 'Thriller',
                'price' => 25.75,
                'available' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Palace Walk',
                'author_id' => 5,
                'category' => 'Historical Fiction',
                'price' => 18.00,
                'available' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
