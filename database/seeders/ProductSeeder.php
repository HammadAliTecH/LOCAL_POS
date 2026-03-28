<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\{Product , Category};
class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
            // Fetch category IDs
        $categories = Category::pluck('id')->toArray(); // [1,2,3,4]

        // 10 demo products
        $products = [
            ['prod_name' => 'Burger', 'quantity' => 50, 'price' => 250, 'description' => 'Delicious beef burger', 'category_id' => $categories[0]],
            ['prod_name' => 'Pizza', 'quantity' => 30, 'price' => 800, 'description' => 'Cheesy pizza slice', 'category_id' => $categories[0]],
            ['prod_name' => 'Milk', 'quantity' => 100, 'price' => 120, 'description' => 'Fresh cow milk', 'category_id' => $categories[1]],
            ['prod_name' => 'Cheese', 'quantity' => 60, 'price' => 400, 'description' => 'Dairy cheese block', 'category_id' => $categories[1]],
            ['prod_name' => 'Coke', 'quantity' => 200, 'price' => 150, 'description' => 'Carbonated drink', 'category_id' => $categories[2]],
            ['prod_name' => 'Orange Juice', 'quantity' => 150, 'price' => 180, 'description' => 'Fresh orange juice', 'category_id' => $categories[2]],
            ['prod_name' => 'Bread', 'quantity' => 80, 'price' => 100, 'description' => 'Whole wheat bread', 'category_id' => $categories[3]],
            ['prod_name' => 'Cake', 'quantity' => 40, 'price' => 600, 'description' => 'Chocolate cake', 'category_id' => $categories[3]],
            ['prod_name' => 'Sandwich', 'quantity' => 70, 'price' => 200, 'description' => 'Veg sandwich', 'category_id' => $categories[0]],
            ['prod_name' => 'Croissant', 'quantity' => 50, 'price' => 250, 'description' => 'Flaky pastry', 'category_id' => $categories[3]],
        ];

        // Insert into DB
        Product::insert($products);
    }
}
