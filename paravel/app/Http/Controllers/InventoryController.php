<?php

namespace App\Http\Controllers;

use App\Models\Color;
use App\Models\Inventory;
use App\Models\Product;
use App\Models\Size;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    function variation(){
        $colors = Color::all();
        $sizes = Size::all();
        return view('backend.product.variation', [
            'colors'=>$colors,
            'sizes'=>$sizes,
        ]);
    }

    function add_color(Request $request){
        Color::insert([
            'color_name'=>$request->color_name,
            'color_code'=>$request->color_code,
        ]);
        return back();
    }
    function add_size(Request $request){
        Size::insert([
            'size_name'=>$request->size_name,
        ]);
        return back();
    }

    function inventory($id){
        $colors = Color::all();
        $sizes = Size::all();
        $product_info = Product::find($id);
        $inventories =  Inventory::where('product_id', $id)->get();
        return view('backend.product.inventory', [
            'product_info'=>$product_info,
            'colors'=>$colors,
            'sizes'=>$sizes,
            'inventories'=>$inventories,
        ]);
    }

    function inventory_store(Request $request, $id){
        $product = Product::find($id);

        if(Inventory::where('product_id', $id)->where('color_id', $request->color_id)->where('size_id', $request->size_id)->exists()){
            Inventory::where('product_id', $id)->where('color_id', $request->color_id)->where('size_id', $request->size_id)->increment('quantity', $request->quantity);
            return back();
        } 
        else{
            Inventory::insert([
                'product_id'=>$id,
                'color_id'=>$request->color_id,
                'size_id'=>$request->size_id,
                'price'=>$request->price,
                'discount'=>$request->discount,
                'discount_price'=>$request->price - ($request->price * $request->discount / 100),
                'quantity'=>$request->quantity,
            ]);
    
            return back();
        }

    }
}
