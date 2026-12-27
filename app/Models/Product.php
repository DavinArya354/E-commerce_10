<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['name', 'slug', 'description', 'price', 'stock', 'image', 'product_category_id'])]
class Product extends Model
{
    public function product_category()
    {
        return $this->belongsTo(ProductCategory::class);
    } 
}
