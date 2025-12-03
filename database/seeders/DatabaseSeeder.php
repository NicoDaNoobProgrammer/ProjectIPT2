<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Seed products
        Product::create([
            'name' => 'Laptop',
            'quantity' => 10,
            'price' => 999.99,
        ]);

        Product::create([
            'name' => 'Mouse',
            'quantity' => 50,
            'price' => 29.99,
        ]);

        Product::create([
            'name' => 'Keyboard',
            'quantity' => 35,
            'price' => 79.99,
        ]);

        Product::create([
            'name' => 'Monitor',
            'quantity' => 15,
            'price' => 299.99,
        ]);
    }
}
