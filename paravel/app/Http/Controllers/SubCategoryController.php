<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Subcategory;
use Carbon\Carbon;
use Illuminate\Http\Request;

class SubCategoryController extends Controller
{
    function subcategory(){
        $categories = Category::all();
        return view('backend.category.subcategory', [
            'categories'=>$categories,
        ]);
    }

    function subcategory_store(Request $request){
        if(Subcategory::where('category_id', $request->category_id)->where('subcategory_name', $request->subcategory_name)->exists()){
            return back()->with('exist', 'subcategory already exist in this Category');
        }

        Subcategory::insert([
            'category_id'=>$request->category_id,
            'subcategory_name'=>$request->subcategory_name,
            'created_at'=>Carbon::now(),
        ]);

        return back();
    }
}
