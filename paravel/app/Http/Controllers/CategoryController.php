<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Subcategory;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class CategoryController extends Controller
{
    function category(){
        $categories = Category::all();
        return view('backend.category.add', compact('categories'));
    }
    function category_store(Request $request){

        $request->validate([
            'category_name'=>['required', "unique:categories"],
            'category_image'=>'required'
        ]);


        $photo = $request->category_image;
        $extension = $photo->extension();
        $file_name = uniqid().'.'.$extension;

        $manager = new ImageManager(new Driver());
        $image = $manager->read($photo);
        $image->save(public_path('uploads/category/'.$file_name));

        Category::insert([
            'category_name'=>$request->category_name,
            'category_image'=>$file_name,
            'created_at'=>Carbon::now(),
        ]);
        return back()->with('category', 'New Category Added');
    }

    function category_delete($id){

        Category::find($id)->delete();
        return back();
    }

    function category_edit($id){
        $category = Category::find($id);
        return view('backend.category.edit', [
            'category'=>$category,
        ]);
    }
    function category_update(Request $request, $id){
        if($request->category_image == ''){
            Category::find($id)->update([
                'category_name'=>$request->category_name,
            ]);
            return back();
        }
        else{
            $category = Category::find($id);
            $delete_from = public_path('uploads/category/'.$category->category_image);
            unlink($delete_from);

            $photo = $request->category_image;
            $extension = $photo->extension();
            $file_name = uniqid().'.'.$extension;

            $manager = new ImageManager(new Driver());
            $image = $manager->read($photo);
            $image->save(public_path('uploads/category/'.$file_name));

            Category::find($id)->update([
                'category_name'=>$request->category_name,
                'category_image'=>$file_name,
            ]);
            return back();
        }
    }

    function trash(){
        $trash_categories = Category::onlyTrashed()->get();
        return view('backend.category.trash', [
            'trash_categories'=>$trash_categories,
        ]);
    }
    function category_restore($id){
        Category::onlyTrashed()->find($id)->restore();
        return back();
    }
    function category_trash_delete($id){
        $category = Category::onlyTrashed()->find($id);
        $delete_from = public_path('uploads/category/'.$category->category_image);
        unlink($delete_from);

        $subs = Subcategory::where('category_id', $id)->get();
        foreach($subs as $sub){
            Subcategory::where('category_id', $sub->category_id)->update([
                'category_id'=>7,
            ]);
        }

        Category::onlyTrashed()->find($id)->forceDelete();
        return back()->with('del_success', 'Category Deleted Permanantly');
    }

    function checked_delete(Request $request){
        foreach($request->category_id as $category_id){
            Category::find($category_id)->delete();
        }
        return back();
    }
}
