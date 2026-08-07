<?php

use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
// use App\Http\Controllers\PaymentController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ConfigurationController;
use App\Http\Controllers\DocumentationController;
use App\Http\Controllers\CatalogFilterController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PromotionController;

use App\Http\Controllers\AIserviceController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\NewsletterController;

Route::get('/', function () {
    return redirect()->route('home');
});

// Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::get('/product/bycategory', [ProductController::class, 'byCategory'])->name('product.byCategory');
Route::get('/product/detail/{slug}', [ProductController::class, 'byDetail'])->name('product.detail');
Route::get('admin/login', [AuthController::class, 'showLoginForm'])->name('admin.login.form');
Route::post('admin/login', [AuthController::class, 'login'])->name('admin.login');
Route::post('admin/logout', [AuthController::class, 'logout'])->name('admin.logout');
Route::get('/search', [ProductController::class, 'globalSearch'])->name('search');
Route::get('/search/integral', [ProductController::class, 'integralSearch'])->name('integralsearch');
Route::get('/conditionsGenerales', function () {
    return \Inertia\Inertia::render('CondUtilisation');
})->name('condGen');
Route::get('/aboutUs', function () {
    return \Inertia\Inertia::render('AboutUs');
})->name('aboutUs');


//fortify mail verification

use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;

// Pour afficher la page "vérifie ton email"
Route::get('/email/verify', function () {
    return \Inertia\Inertia::render('Auth/VerifyEmail');
})->middleware('auth')->name('verification.notice');

// Pour cliquer sur le lien dans l’email
Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();
    return redirect()->route('home')->with('success', 'Email vérifié avec succès.');
})->middleware(['auth', 'signed'])->name('verification.verify');

// Pour renvoyer l’email de vérification
Route::post('/email/verification-notification', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();

    return back()->with('message', 'Vérification renvoyée.');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');

Route::post('/newsletter/subscribe', [NewsletterController::class, 'subscribe'])->name('newsletter.subscribe');
Route::get('/newsletter/verify/{token}', [NewsletterController::class, 'verifyByLink']);
Route::post('/newsletter/unsubscribe/user', [NewsletterController::class, 'unsubscribe_user'])->name('newsletter.unsubscribe.user');
Route::get('/newsletter/unsubscribe/{token}', [NewsletterController::class, 'unsubscribe'])->name('newsletter.unsubscribe');


Route::post('/aboutUs/message', [MessageController::class, 'store'])->name('aboutUs.message');


Route::middleware(['auth:web'/*,'verified'*/])->group(function () {
    // Panier
    Route::post('/cart/add', 'App\Http\Controllers\CartController@add')->name('cart.add');
    Route::post('/cart/remove', 'App\Http\Controllers\CartController@remove')->name('cart.remove');
    Route::post('/cart/update-quantity', 'App\Http\Controllers\CartController@updateQuantity')->name('cart.update-quantity');
    Route::get('/cart/count', 'App\Http\Controllers\CartController@count')->name('cart.count');
    Route::get('/cart/details', 'App\Http\Controllers\CartController@index')->name('cart.index');
    Route::get('/cart/contents', 'App\Http\Controllers\CartController@contents')->name('cart.contents');

    // Favoris
    Route::post('/wishlist/add', 'App\Http\Controllers\WishlistController@add')->name('wishlist.add');
    Route::post('/wishlist/remove', 'App\Http\Controllers\WishlistController@remove')->name('wishlist.remove');
    Route::get('/wishlist/check', 'App\Http\Controllers\WishlistController@check')->name('wishlist.check');
    Route::get('/wishlist/details', 'App\Http\Controllers\WishlistController@index')->name('wishlist.index');
    Route::get('/wishlist/contents', 'App\Http\Controllers\WishlistController@contents')->name('wishlist.contents');

    //commandes
    Route::get('/order/check-out', [OrderController::class, 'clientOrder'])->name('order.client');
    Route::get('/order/list', [OrderController::class, 'ordersDetails'])->name('order.liste');
    Route::post('/order/storeClient', [OrderController::class, 'storeClientOrder'])->name('order.store_client');
    Route::post('/order/canceled/{id}', [OrderController::class, 'cancelledOrder'])->name('order.canceled_order');

    //commentaires
    Route::post('/rewiews/rate-product', [ReviewController::class, 'store'])->name('reviews.rating');
});

Route::middleware(['auth'])->group(function () {
        //notifications
        Route::get('/notifications/get-all', [NotificationController::class, 'index'])->name('notifications.getall');
        Route::get('/notifications/get-all-json', [NotificationController::class, 'allnotifdata'])->name('notifications.getalljson');
        Route::post('/notifications/markAsRead/{id}', [NotificationController::class, 'markAsRead'])->name('notifications.markasread');
        Route::post('/notifications/markAllAsRead', [NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-asread');
        Route::delete('/notifications/delete/{id}', [NotificationController::class, 'deleteNotification'])->name('notifications.delete');
        Route::delete('/notifications/delete-all', [NotificationController::class, 'deleteAllNotifications'])->name('notifications.deleteAll');
});

Route::middleware(['admin'/*,'verified'*/])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    Route::resource('categories', CategoryController::class);
    Route::resource('products', ProductController::class);
    Route::resource('orders', OrderController::class);

    // Routes pour les données du graphique amCharts
    Route::get('/dashboard/daily-data/{month}', [AdminController::class, 'getDailyData'])
        ->name('admin.dashboard.daily-data')
        ->where('month', '[1-9]|1[0-2]');
    Route::get('/dashboard/realtime-stats', [AdminController::class, 'getRealTimeStats'])
        ->name('admin.dashboard.realtime-stats');
    // Route::resource('payments', PaymentController::class);
    // Route::resource('transactions', TransactionController::class)->except(['create']);
    Route::resource('users', UserController::class);
    Route::resource('reviews', ReviewController::class);
    Route::resource('promotions', PromotionController::class);
    Route::resource('messages', MessageController::class);

    Route::post('promotions/toggle/{id}', [PromotionController::class, 'toggle'])->name('admin.promotions.toggle');
    Route::patch('/users/{id}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggleStatus');
    // Filtres dynamiques du catalogue
    Route::resource('catalog-filters', CatalogFilterController::class)->except(['show']);
    Route::post('catalog-filters/{catalog_filter}/toggle', [CatalogFilterController::class, 'toggle'])->name('catalog-filters.toggle');
    Route::post('catalog-filters/restore-defaults', [CatalogFilterController::class, 'restoreDefaults'])->name('catalog-filters.restore-defaults');

    Route::get('configurations', [ConfigurationController::class, 'index'])->name('configurations.index');
    Route::post('configurations/update-all', [ConfigurationController::class, 'updateAll'])->name('configurations.updateAll');
    Route::get('/disposition-preview/{disposition}', [ConfigurationController::class, 'getDispositionPreview']);
    Route::resource('configurations', ConfigurationController::class);
    // Mode d'emploi de la plateforme, à destination de l'admin.
    Route::get('documentation', [DocumentationController::class, 'index'])->name('admin.documentation');

    Route::post('/generateProdDesc', [AIserviceController::class, 'generateProduitDescription'])->name('ai.prod_desc');
    Route::post('/generateCategDesc', [AIserviceController::class, 'generateCategDescription'])->name('ai.categ_desc');

});

// Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');



