<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    function rel_to_gal(){
        return $this->hasMany(Gallery::class, 'product_id', 'id');
    }
    function rel_to_cat(){
        return $this->belongsTo(Category::class, 'category_id');
    }
    function rel_to_subcat(){
        return $this->belongsTo(Subcategory::class, 'subcategory_id');
    }
    function rel_to_inventory(){
        return $this->hasMany(Inventory::class, 'product_id');
    }
}
