<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\PassReset;
use App\Notifications\PassResetNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Throwable;
use Illuminate\Support\Facades\Notification;

class CustomerController extends Controller
{
    function register(Request $request){
        $request->validate([
            'name'=>'required',
            'email'=>'required',
            'password'=>'required',
        ]);


        try {
            Customer::insert([
                'name'=>$request->name,
                'email'=>$request->email,
                'password'=>bcrypt($request->password),
            ]);
            return response()->json([
                'success'=>'Customer Registered Successfully',
            ]);
        } 
        catch (\Throwable $th) {
            return response()->json([
                'error'=>'something went wrong',
            ]);
        }
    }

    function login(Request $request){
        $customer = Customer::where('email', $request->email)->first();

        if (! $customer || ! Hash::check($request->password, $customer->password)) {
            return response()->json([
                'error' => 'The provided credentials are incorrect.',
            ], 401);
        }
     
        $token = $customer->createToken('token')->plainTextToken;

        return response()->json([
            'token'=>$token,
        ]);
    }

    function logout(Request $request){
        if($request->user()){
            $request->user()->token()->delete();
            return response()->json([
                'message'=> 'Customer Logged Out Successfully',
            ],200);
        }
        else {
            return response()->json([
                'message'=> 'Already Logged Out',
            ],200);
        }
    }

    function update(Request $request, $id){
        $customer = Customer::find($id);
        if($request->current_password == ''){
            Customer::find($id)->update([
                'name'=>$request->name,
                'email'=>$request->email,
                'address'=>$request->address,
            ]);

            return response()->json([
                'success'=> 'Customer Updated successFully'
            ]);
        }
        else{
            $request->validate([
                'password'=>['required', 'confirmed'],
                'password_confirmation'=>'required',
            ]);
            try {
                if(!password_verify($request->current_password, $customer->password)){
                    return response()->json([
                        'wrong'=> 'Current Password not matched',
                    ]);
                }
                Customer::find($id)->update([
                    'name'=>$request->name,
                    'email'=>$request->email,
                    'address'=>$request->address,
                    'password'=>bcrypt($request->password),
                ]);

                return response()->json([
                    'success'=> 'Customer Updated successFully'
                ]);

            } 
            catch (\Throwable $th) {
                return response()->json([
                    'errror'=> 'something went wrong'
                ]);
            }
        }
    }

    function forgot_password(Request $request){
        
        if(Customer::where('email', $request->email)->exists()){
            $customer = Customer::where('email', $request->email)->first();
            $token = uniqid();

            PassReset::insert([
                'customer_id'=>$customer->id,
                'token'=>$token,
            ]);

            Notification::send($customer, new PassResetNotification($token));

            return response()->json([
                'token' => $token,
            ]);


        }
        else{
            return response()->json([
                'notexist' => 'Email Does Not Exist',
            ]);
        }
    }

    function password_reset(Request $request){
        if(PassReset::where('token', $request->token)->exists()){
            $customer = PassReset::where('token', $request->token)->first();
            Customer::find($customer->customer_id)->update([
                'password' => bcrypt($request->password),
            ]);

            $customer->delete();

            return response()->json([
                'success' => 'Password Reset Successfully'
            ]);
        }
        else{
            return response()->json([
                'not_exist' => 'Link Expired'
            ]);
        }
        
    }
}
