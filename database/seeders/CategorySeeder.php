<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;
class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::insert([

            [ 'cat_name' => 'FAST FOOD' , 'status' => 'active' ] , 
            [ 'cat_name' => 'DAIRY PRODUCTS' , 'status' => 'non-active' ] ,
            [ 'cat_name' => 'BEVERAGE ITEMS' , 'status' => 'active' ] ,
            [ 'cat_name' => 'BAKERY PRODUCTS' , 'status' => 'active' ] , 

            ]);
    }
}
