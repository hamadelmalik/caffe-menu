<?php
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OptionTypeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductOptionController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\KashierController;
use App\Http\Controllers\InvoiceController;
use Illuminate\Support\Facades\Route;
use App\Models\Product;
use App\Models\Category;

// Display the store homepage with all categories and products

Route::get('/', function () {

    $categories = Category::all();

    $products = Product::with('category')->get();

    return view('caffefrontend.index', compact('categories', 'products'));

})->name('store.home');

Route::resource('categories', CategoryController::class);
Route::resource('products', ProductController::class);
Route::get('/admin/products', [ProductController::class, 'manage'])
    ->name('admin.products.index');
Route::get('/fix-image-paths', [ProductController::class, 'fixImagePaths']);
Route::get('/register-form', function () {
    return view('auth.register');
});

Route::get('/product-options/create', [ProductOptionController::class, 'create'])->name('product-options.create');
Route::post('/product-options/store', [ProductOptionController::class, 'store'])->name('product-options.store');
Route::resource('option-types', OptionTypeController::class);
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');
    //backup---
    Route::get('/backup',
[BackupController::class,'index'])
->name('backup.index');


Route::post('/backup/create',
[BackupController::class,'create'])
->name('backup.create');
// ==================== Payment ====================

Route::post('/kashier/payment', [
    KashierController::class,
    'createPayment'
]);

Route::any('/payment/callback', [
    KashierController::class,
    'paymentCallback'
]);
//--------------------

Route::get('/kashier/payment', function () {
    return view('kashier-payment');
});
//---------payment-success
Route::get('/payment-success', function () {
    return response()->json([
        'success' => true,
        'order_id' => request('order_id'),
    ]);
});
