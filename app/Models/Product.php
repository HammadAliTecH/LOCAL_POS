<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Product extends Model
{
   use softDeletes;

   protected $fillable = ['prod_name' , 'quantity' , 'price' , 'description' , 'category_id'];

   public function categories()
   {
    return $this->belongsTo(category::class);
   }
}
