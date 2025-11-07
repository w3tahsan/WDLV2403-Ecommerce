<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Auth;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class HomeController extends Controller
{
    function dashboard(){
        return view('dashboard');
    }

    function users(){
        $users = User::where('id', '!=', Auth::id())->get();
        $total = User::count();
        return view('backend.user.users', compact('users', 'total'));
    }
    function user_delete($id){
        User::find($id)->delete();
        return back()->with('success', 'User Deleted Successfully');
    }

    function user_edit(){
        return view('backend.user.edit');
    }

    function user_update(Request $request){
        User::find(Auth::id())->update([
            'name'=>$request->name,
            'email'=>$request->email,
        ]);
        return back()->with('success', 'profile updated!');
    }

    function password_update(Request $request){
        $request->validate([
            'current_password'=>'required',
            'password'=>['required', 'confirmed', Password::min(8)
            ->letters()
            ->mixedCase()
            ->numbers()
            ->symbols()],
            'password_confirmation'=>'required',
        ],[
            'current_password.required'=>'oi beta bortoman password de!'
        ]);


        if(password_verify($request->current_password, Auth::user()->password)){
            if(password_verify($request->password, Auth::user()->password)){
                return back()->with('same', 'you cannot use same password again');
            }
            else{
                User::find(Auth::id())->update([
                    'password'=>bcrypt($request->password),
                ]);
                return back()->with('pass', 'Password Changed');
            }
        }
        else{
            return back()->with('current', 'Current Password Not Matched');
        }
    }

    function photo_update(Request $request){

        $request->validate([
            'photo'=>'required',
            'photo'=>'mimes:png,jpg',
            'photo'=>'max:512',
        ]);
        
        $photo = $request->photo;
        $extension = $photo->extension();
        $file_name = uniqid().'.'.$extension;
        
        if(Auth::user()->photo != null){
            $delete_from = public_path('uploads/users/'.Auth::user()->photo);
            unlink($delete_from);
        }

        $manager = new ImageManager(new Driver());
        $image = $manager->read($photo);
        $image->scale(width: 300);
        $image->save(public_path('uploads/users/'.$file_name));

        User::find(Auth::id())->update([
            'photo'=>$file_name,
        ]);
        return back()->with('photo', 'Photo Updated');
    }
    
}
