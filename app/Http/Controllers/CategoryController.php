<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class CategoryController extends Controller
{
   // DISPLAY ALL CATEGORIES
    public function index()
    {
       $categories = Category::all();
       return response()->json(['all_categories' => $categories]);  
    }
   // STORE CATEGORY
    public function store(Request $request)
    {
        $validated_request = $request->validate([
            'cat_name' => 'required|string|unique',
            'status' => 'required|in : active , non-active'
        ]);
     
        Category::create([
            'cat_name' => $validated_request->cat_name , 
            'status' => $validated_request->status 
        ]);

         return response()->json(['message' => 'CATEGORY CREATED SUCCESSFULLY']);  
    }
    // DISPLAY SPECIFIED CATEGORY
    public function show(Category $category)
    {
        return response()->json(['category' => $category]);  
    }
   //UPDATE CATEGORY
    public function update(Request $request, Category $category)
    {
        $validated_request = $request->validate([
            'cat_name' => ['sometimes','string',Rule::unique('categories')->ignore($categoryId)],
            'status' => 'sometimes|in:active,non-active'
        ]);
          
        $category->update($validated_request);

       return response()->json(['message' => 'CATEGORY UPDATED SUCCESSFULLY']); 

    }
//DELETE THE CATGORY
    public function destroy(Category $category)
    {
       $category->delete();

       return response()->json(['message' => 'CATEGORY DELETED SUCCESSFULLY']); 
    }
    // JUST SUPPLY ACTIVE ITEMS 
    public function active_items()
    {
        $categories = Category::where('status','active')->get();
       return response()->json(['all_categories' => $categories]);  
    }
}
