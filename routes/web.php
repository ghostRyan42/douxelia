<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;


Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('admin/login', [AuthController::class, 'showLoginForm'])->name('admin.login.form');
Route::post('admin/login', [AuthController::class, 'login'])->name('admin.login');
Route::post('admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

// Route::middleware(['auth:admin'])->group(function () {
//     Route::get('admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
// });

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

