<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Member;
class MemberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         Member::insert([
            [
                'name' => 'Ali Daher',
                'email' => 'ali@example.com',
                'phone' => '70111222',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Sara Ahmad',
                'email' => 'sara@example.com',
                'phone' => '71123456',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Omar Khaled',
                'email' => 'omar@example.com',
                'phone' => '03123456',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Lina Hassan',
                'email' => 'lina@example.com',
                'phone' => '76123456',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'John Smith',
                'email' => 'john@example.com',
                'phone' => '55123456',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
