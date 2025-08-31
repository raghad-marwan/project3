<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Profile;
use App\Models\Product;
use App\Models\Order;
use App\Models\Order_item;
use App\Models\Category;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
      // User::factory(20)->create();
        //Profile::factory(10)->create();
        // Profile::factory(20)->create();
        // Product::factory(40)->create();
       // Order::factory(40)->create();
       Category::factory(40)->create();
       Order_item::factory(40)->create();
        User::factory()->create([
            'name' => 'Test User',
             'email' => 'test' . uniqid() . '@example.com', // إيميل دايمًا مختلف
        ]);
    }
}
