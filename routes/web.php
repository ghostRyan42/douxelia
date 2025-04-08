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
use App\Http\Controllers\PromotionController;


Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::get('/product/bycategory', [ProductController::class, 'byCategory'])->name('product.byCategory');
Route::get('admin/login', [AuthController::class, 'showLoginForm'])->name('admin.login.form');
Route::post('admin/login', [AuthController::class, 'login'])->name('admin.login');
Route::post('admin/logout', [AuthController::class, 'logout'])->name('admin.logout');


Route::middleware(['auth'])->prefix('admin')->group(function () {
    // Route::get('/admin/dashboard', [DashboardController::class, 'index']);
    
    Route::resource('categories', CategoryController::class);
    Route::resource('products', ProductController::class);
    Route::resource('orders', OrderController::class);
    Route::resource('payments', PaymentController::class);
    Route::resource('transactions', TransactionController::class);
    Route::resource('users', UserController::class);
    Route::resource('reviews', ReviewController::class);
    Route::resource('promotions', PromotionController::class);
    Route::post('promotions/toggle/{id}', [PromotionController::class, 'toggle'])->name('admin.promotions.toggle');
    Route::get('configurations', [ConfigurationController::class, 'index'])->name('configurations.index');
    Route::post('configurations/update-all', [ConfigurationController::class, 'updateAll'])->name('configurations.updateAll');
    Route::get('/disposition-preview/{disposition}', [ConfigurationController::class, 'getDispositionPreview']);

});

Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');



