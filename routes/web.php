<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ConfigurationController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\AIserviceController;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::get('/product/bycategory', [ProductController::class, 'byCategory'])->name('product.byCategory');
Route::get('/product/detail/{slug}', [ProductController::class, 'byDetail'])->name('product.detail');
Route::get('admin/login', [AuthController::class, 'showLoginForm'])->name('admin.login.form');
Route::post('admin/login', [AuthController::class, 'login'])->name('admin.login');
Route::post('admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

Route::middleware(['auth:web'])->group(function () {
    // Panier
    Route::post('/cart/add', 'App\Http\Controllers\CartController@add')->name('cart.add');
    Route::post('/cart/remove', 'App\Http\Controllers\CartController@remove')->name('cart.remove');
    Route::post('/cart/update-quantity', 'App\Http\Controllers\CartController@updateQuantity')->name('cart.update-quantity');
    Route::get('/cart/count', 'App\Http\Controllers\CartController@count')->name('cart.count');
    Route::get('/cart/details', 'App\Http\Controllers\CartController@index')->name('cart.index');
    
    // Favoris
    Route::post('/wishlist/add', 'App\Http\Controllers\WishlistController@add')->name('wishlist.add');
    Route::post('/wishlist/remove', 'App\Http\Controllers\WishlistController@remove')->name('wishlist.remove');
    Route::get('/wishlist/check', 'App\Http\Controllers\WishlistController@check')->name('wishlist.check');
    Route::get('/wishlist/details', 'App\Http\Controllers\WishlistController@index')->name('wishlist.index');

    //commandes
    Route::get('/order/check-out', [OrderController::class, 'clientOrder'])->name('order.client');
    Route::post('/order/storeClient', [OrderController::class, 'storeClientOrder'])->name('order.store_client');
});

Route::middleware(['auth'])->prefix('admin')->group(function () {
    // Route::get('/admin/dashboard', [DashboardController::class, 'index']);

    Route::resource('categories', CategoryController::class);
    Route::resource('products', ProductController::class);
    Route::resource('orders', OrderController::class);
    Route::resource('payments', PaymentController::class);
    Route::resource('transactions', TransactionController::class);
    Route::resource('users', UserController::class);
    Route::resource('reviews', ReviewController::class);
    Route::resource('configurations', ConfigurationController::class);
    Route::post('/generateProdDesc', [AIserviceController::class, 'generateProduitDescription'])->name('ai.prod_desc');
    Route::post('/generateCategDesc', [AIserviceController::class, 'generateCategDescription'])->name('ai.categ_desc');

});

 Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');



// Route::middleware(['auth:web'])->group(function () {
    // Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');

    // Gestion du panier
//     Route::prefix('cart')->group(function () {
//         Route::get('/', [CartController::class, 'index'])->name('cart.index');
//         Route::post('/add/{product}', [CartController::class, 'add'])->name('cart.add');
//         Route::post('/remove/{product}', [CartController::class, 'remove'])->name('cart.remove');
//     });

//     // Gestion des commandes
//     Route::prefix('orders')->group(function () {
//         Route::get('/', [OrderController::class, 'index'])->name('orders.index');
//         Route::get('/{order}', [OrderController::class, 'show'])->name('orders.show');
//         Route::post('/create', [OrderController::class, 'store'])->name('orders.create');
//     });

//     // Paiement
//     Route::prefix('payments')->group(function () {
//         Route::get('/', [PaymentController::class, 'index'])->name('payments.index');
//         Route::post('/process', [PaymentController::class, 'process'])->name('payments.process');
//     });

//     // Avis clients
//     Route::prefix('reviews')->group(function () {
//         Route::post('/{product}', [ReviewController::class, 'store'])->name('reviews.store');
//     });
// });

// // ===============================
// // Routes ADMIN (Protégées par middleware)
// // ===============================
// Route::middleware(['auth:admin'])->prefix('admin')->group(function () {
//     Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

//     // Gestion des produits
//     Route::prefix('products')->group(function () {
//         Route::get('/', [ProductController::class, 'index'])->name('admin.products.index');
//         Route::get('/create', [ProductController::class, 'create'])->name('admin.products.create');
//         Route::post('/store', [ProductController::class, 'store'])->name('admin.products.store');
//         Route::get('/edit/{product}', [ProductController::class, 'edit'])->name('admin.products.edit');
//         Route::post('/update/{product}', [ProductController::class, 'update'])->name('admin.products.update');
//         Route::delete('/delete/{product}', [ProductController::class, 'destroy'])->name('admin.products.destroy');
//     });

//     // Gestion des commandes
//     Route::prefix('orders')->group(function () {
//         Route::get('/', [OrderController::class, 'adminIndex'])->name('admin.orders.index');
//         Route::get('/{order}', [OrderController::class, 'adminShow'])->name('admin.orders.show');
//         Route::post('/status/{order}', [OrderController::class, 'updateStatus'])->name('admin.orders.status');
//     });

//     // Gestion des utilisateurs (clients)
//     Route::prefix('users')->group(function () {
//         Route::get('/', [AdminController::class, 'listUsers'])->name('admin.users.index');
//         Route::get('/{user}', [AdminController::class, 'showUser'])->name('admin.users.show');
//         Route::delete('/{user}', [AdminController::class, 'deleteUser'])->name('admin.users.delete');
//     });
// });

// ===============================
// Logout (utilisable par admin & client)
// ===============================
// Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

