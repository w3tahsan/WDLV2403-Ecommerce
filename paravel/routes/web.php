<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SubCategoryController;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\RoleController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StripePaymentController;

Route::get('/', [FrontendController::class, 'welcome']);

Route::get('/dashboard', [HomeController::class, 'dashboard'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';

// users
Route::get('/user/list', [HomeController::class, 'users'])->name('user.list');
Route::get('/user/delete/{id}', [HomeController::class, 'user_delete'])->name('user.delete');
Route::get('/user/edit', [HomeController::class, 'user_edit'])->name('user.edit');
Route::post('/user/update', [HomeController::class, 'user_update'])->name('user.update');
Route::post('/password/update', [HomeController::class, 'password_update'])->name('password.update');
Route::post('/photo/update', [HomeController::class, 'photo_update'])->name('photo.update');


//Category
Route::get('/category', [CategoryController::class, 'category'])->name('add.category');
Route::post('/category/store', [CategoryController::class, 'category_store'])->name('store.category');
Route::get('/category/delete/{id}', [CategoryController::class, 'category_delete'])->name('category.delete');
Route::get('/category/edit/{id}', [CategoryController::class, 'category_edit'])->name('category.edit');
Route::post('/category/update/{id}', [CategoryController::class, 'category_update'])->name('category.update');
Route::get('/trash', [CategoryController::class, 'trash'])->name('category.trash');
Route::get('/trash/restore/{id}', [CategoryController::class, 'category_restore'])->name('category.restore');
Route::get('/trash/delete/{id}', [CategoryController::class, 'category_trash_delete'])->name('category.trash.delete');
Route::post('/checked/delete', [CategoryController::class, 'checked_delete'])->name('checked.delete');

//Subcategory
Route::get('/add/subcategory', [SubCategoryController::class, 'subcategory'])->name('add.subcategory');
Route::post('/subcategory/store', [SubCategoryController::class, 'subcategory_store'])->name('subcategory.store');

// Tags
Route::get('/tags', [TagController::class, 'tags'])->name('tags');
Route::post('/tags/store', [TagController::class, 'tags_store'])->name('tags.store');

//Product
Route::get('/add/product', [ProductController::class, 'add_product'])->name('add.prpduct');
Route::post('/getSubcategory', [ProductController::class, 'getSubcategory']);
Route::post('/product/store', [ProductController::class, 'product_store'])->name('product.store');
Route::get('/product/list', [ProductController::class, 'product_list'])->name('product.list');
Route::get('/product/view/{id}', [ProductController::class, 'product_view'])->name('product.view');
Route::get('/product/delete/{id}', [ProductController::class, 'product_delete'])->name('product.delete');
Route::get('/variation', [InventoryController::class, 'variation'])->name('variation');
Route::post('/add/color', [InventoryController::class, 'add_color'])->name('add.color');
Route::post('/add/size', [InventoryController::class, 'add_size'])->name('add.size');
Route::get('/inventory/{id}', [InventoryController::class, 'inventory'])->name('inventory');
Route::post('/inventory/store/{id}', [InventoryController::class, 'inventory_store'])->name('inventory.store');


//Coupon
Route::get('/coupon', [CouponController::class, 'coupon'])->name('coupon');
Route::post('/add/coupon', [CouponController::class, 'add_coupon'])->name('add.coupon');

//order
Route::get('/orders', [OrderController::class, 'orders'])->name('orders');
Route::post('/change/status/{id}', [OrderController::class, 'change_status'])->name('change.status');
Route::get('invoice/download/{id}', [OrderController::class, 'invoice_download'])->name('invoice.download');
Route::get('invoice/print/{id}', [OrderController::class, 'invoice_print'])->name('invoice.print');

//stripe
Route::controller(StripePaymentController::class)->group(function () {
    Route::get('stripe', 'stripe')->name('stripe');
    Route::post('stripe/{order_id}', 'stripePost')->name('stripe.post');
});


//Role Controller
Route::get('/role/manager', [RoleController::class, 'role_manager'])->name('role.manager');
Route::post('/create/permission', [RoleController::class, 'create_permission'])->name('create.permission');
Route::post('/create/role', [RoleController::class, 'create_role'])->name('create.role');
Route::post('/assign/role', [RoleController::class, 'assign_role'])->name('assign.role');
Route::get('/remove/role/{id}', [RoleController::class, 'remove_role'])->name('remove.role');