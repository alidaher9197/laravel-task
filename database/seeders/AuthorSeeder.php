<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Author;
class AuthorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Author::insert([
            [
                'name' => 'J.K. Rowling',
                'country' => 'United Kingdom',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'George Orwell',
                'country' => 'United Kingdom',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Paulo Coelho',
                'country' => 'Brazil',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Dan Brown',
                'country' => 'United States',
                'created_at' => now(),
                'updated_at' => now(),  
            ],
            [
                'name' => 'Naguib Mahfouz',
                'country' => 'Egypt',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
