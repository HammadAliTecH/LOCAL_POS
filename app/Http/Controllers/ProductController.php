<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Requests\ProductRequest;
use App\Http\Requests\UpdateProduct;
class ProductController extends Controller
{
   //SHOW ALL PRODUCTS
    public function index()
    {
        $products = Product::all();
        return response()->json(['all_products' => $products]);  
    }
    // STORE PRODUCTS
    public function store(ProductRequest $request)
    {
        $request = ['name' => 'Cheese', 'quantity' => 60, 'price' => 400, 'description' => 'Dairy cheese block', 'category_id' => 2] ;
        //VERIFY THE STATUS OF CATEGORY
        $check_status = Category::whereId($request->category)->pluck('status');
        if($check_status == 'non-active')
            {
                 return response()->json(['message' => 'SELECTED CATEGORY IS INACTIVE , ACTIVATE IT BEFORE INSERTING']);  
            }
       $validated_data = $request->validated();

       Product::create($validated_data->all());

       return response()->json(['message' => 'PRODUCT CREATED SUCCESSFULLY']); 
    }

    // SHOW SPECIFIED PRODUCT
    public function show(Product $product)
    {
       return response()->json(['product' => $product]);  
    }
    
    //UPDATE PRODUCT
    public function update(UpdateProduct $request, Product $product)
    {
       $validated_data = $request->validated();

       Product::update($validated_data->all());

       return response()->json(['message' => 'PRODUCT UPDATED SUCCESSFULLY']); 
    }
   
    // 
    public function destroy(Product $product)
    {
      $product->delete();

       return response()->json(['message' => 'PRODUCT DELETED SUCCESSFULLY']); 
    }
}
