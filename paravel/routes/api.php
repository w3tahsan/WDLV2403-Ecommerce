<?php

use App\Http\Controllers\API\CartController;
use App\Http\Controllers\API\CategoryController;
use App\Http\Controllers\API\CustomerController;
use App\Http\Controllers\API\ProductController;
use App\Http\Controllers\API\CheckoutController;
use App\Http\Controllers\API\OrderController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/customer/info', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

//Customer
Route::post('/customer/register', [CustomerController::class, 'register']);
Route::post('/customer/login', [CustomerController::class, 'login']);
Route::post('/customer/logout', [CustomerController::class, 'logout']);
Route::post('/customer/profile/update/{id}', [CustomerController::class, 'update']);
Route::post('/forgot/password', [CustomerController::class, 'forgot_password']);
Route::post('/password/reset', [CustomerController::class, 'password_reset']);

//categories
Route::get('/categories', [CategoryController::class, 'categories']);

//product
Route::get('/new/products', [ProductController::class, 'new_products']);
Route::get('/all/products', [ProductController::class, 'all_products']);
Route::get('product/details/{id}', [ProductController::class, 'product_details']);
Route::get('colors', [ProductController::class, 'colors']);
Route::post('search', [ProductController::class, 'search']);

//Cart
Route::post('add/cart', [CartController::class, 'add_cart']);
Route::get('cart/{id}', [CartController::class, 'cart']);
Route::post('update/cart', [CartController::class, 'cart_update']);

//Checkout
Route::post('apply/coupon', [CheckoutController::class, 'apply_coupon']);
Route::post('checkout', [CheckoutController::class, 'checkout']);

//order
Route::get('/myorder/{id}', [OrderController::class, 'myorder']);
Route::get('invoice/{id}', [OrderController::class, 'invoice_download']);
