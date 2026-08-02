<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->updateOrCreate(
            ['email' => 'abdalla230105175@sut.edu.eg'],
            [
                'name' => 'Verox',
                'role' => 'admin',
                'password' => Hash::make('Verox@2026'),
            ]
        );

        $normalUser = User::query()->updateOrCreate(
            ['email' => 'abdallah@example.com'],
            [
                'name' => 'Abdallah',
                'role' => 'user',
                'password' => Hash::make('User@12345'),
            ]
        );

        // Create Categories
        $categories = \App\Models\Category::factory()->count(10)->create();

        // Create 50 Products and assign them to random categories and the admin
        \App\Models\Product::factory()->count(50)->create(function () use ($admin, $categories) {
            return [
                'admin_id' => $admin->id,
                'user_id' => $admin->id,
                'category_id' => $categories->random()->id,
            ];
        });
    }
}
