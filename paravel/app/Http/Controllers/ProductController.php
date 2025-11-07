<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Gallery;
use App\Models\Product;
use App\Models\Subcategory;
use App\Models\Tag;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    function add_product(){
        $categories = Category::all();
        $subcategories = Subcategory::all();
        $tags = Tag::all();
        return view('backend.product.add', [
            'tags'=>$tags,
            'subcategories'=>$subcategories,
            'categories'=>$categories,
        ]);
    }
    function getSubcategory(Request $request){
        $subcategory = Subcategory::where('category_id', $request->category_id)->get();
        $str = '<option value="">Select Sub Category</option>';
        foreach($subcategory as $sub){
            $str .= '<option value="'.$sub->id.'">'.$sub->subcategory_name.'</option>';
        }
        echo $str;
    }

    function product_store(Request $request){
        $after_implode_tag = implode(',', $request->tag_id);
        $slug = str_replace(' ', '-', Str::lower($request->product_name)).'-'.random_int(200000,1000000);

        $preview = $request->preview;
        $extension = $preview->extension();
        $file_name = uniqid().'.'.$extension;

        $manager = new ImageManager(new Driver());
        $image = $manager->read($preview);
        $image->save(public_path('uploads/product/preview/'.$file_name));

       $product_id = Product::insertGetId([
            'sku'=>$request->sku,
            'category_id'=>$request->category_id,
            'subcategory_id'=>$request->subcategory_id,
            'tags_id'=>$after_implode_tag,
            'product_name'=>$request->product_name,
            'slug'=>$slug,
            'short_desp'=>$request->short_desp,
            'long_desp'=>$request->long_desp,
            'preview'=>"http://127.0.0.1:8000/uploads/product/preview/$file_name",
            'created_at'=>Carbon::now(),
       ]);

        foreach($request->gallery as $gallery){
                $extension2 = $gallery->extension();
                $file_name2 = uniqid().'.'.$extension2;
                $manager = new ImageManager(new Driver());
                $image = $manager->read($gallery);
                $image->save(public_path('uploads/product/gallery/'.$file_name2));

                Gallery::insert([
                    'product_id'=>$product_id,
                    'gallery'=>"http://127.0.0.1:8000/uploads/product/gallery/$file_name2",
                ]);
        }

       return back()->with('product_added', 'New Product Added');
    }

    function product_list(){
        $products = Product::all();
        return view('backend.product.list', [
            'products'=>$products,
        ]);
    }

    function product_view($id){
        $product = Product::find($id);
        return view('backend.product.view', [
            'product'=>$product,
        ]);
    }

    function product_delete($id){

        $product = Product::select('preview')->where('id', $id)->get();
        $delete_preview = public_path('/uploads/product/preview/'.$product->first()->preview);
        unlink($delete_preview);

        $galleries = Gallery::where('product_id', $id)->get();
        foreach ($galleries as $gallery){
            $delete_gallary = public_path('/uploads/product/gallery/'.$gallery->gallery);
            unlink($delete_gallary);
            Gallery::find($gallery->id)->delete();
        }
        Product::find($id)->delete();
        return back();
    }

    

}
