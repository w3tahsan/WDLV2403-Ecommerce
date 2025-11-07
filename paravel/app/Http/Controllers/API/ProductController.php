<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Color;
use App\Models\Product;
use App\Models\Tag;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    function new_products()
    {
        $new_products = Product::with('rel_to_inventory')->latest()->take(4)->get();

        return response()->json([
            'new_products' => $new_products
        ]);
    }

    function all_products()
    {
        $all_products = Product::with('rel_to_inventory')->latest()->get();

        return response()->json([
            'all_products' => $all_products,
        ]);
    }

    function product_details($id)
    {
        $product_details = Product::with([
            'rel_to_gal',
            'rel_to_inventory.rel_to_color',
            'rel_to_inventory.rel_to_size',
        ])->find($id);

        $tagsId = explode(',', $product_details->tags_id);
        $tags = Tag::whereIn('id', $tagsId)->get();

        $related_products = Product::with('rel_to_inventory')->where('category_id', $product_details->category_id)->where('id', '!=', $product_details->id)->get();

        return response()->json([
            'product_details' => $product_details,
            'tags' => $tags,
            'related_products' => $related_products,
        ]);
    }

    function colors(){
        $colors = Color::all();
        return response()->json([
            'colors'=>$colors
        ]);
    }

    function search(Request $request){
        $categoryIds = $request->input('category_ids',[]);
        $colorIds = $request->input('color_ids',[]);
        $minPrice = $request->input('min_price',0);
        $maxPrice = $request->input('max_price',9999999);

        $query = Product::query();

        if(!empty($categoryIds)){
            $query->whereIn('category_id', $categoryIds);
        }

        if(!empty($colorIds) || $minPrice > 0 || $maxPrice < 9999999){
            $query->whereHas('rel_to_inventory', function($q) use ($colorIds, $minPrice, $maxPrice){
                $q->whereBetween('discount_price', [$minPrice, $maxPrice]);
                if(!empty($colorIds)){
                    $q->whereIn('color_id', $colorIds);
                }
            });
        }

        $query->with(['rel_to_inventory' =>  function($q) use ($colorIds, $minPrice, $maxPrice){
            $q->whereBetween('discount_price', [$minPrice, $maxPrice]);
            if(!empty($colorIds)){
                    $q->whereIn('color_id', $colorIds);
            }
        }]);

        $products = $query->get();
        return response()->json([
            'products'=>$products
        ]);
    }
}
