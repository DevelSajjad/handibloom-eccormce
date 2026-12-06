<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DeliveryMethodController;
use App\Http\Controllers\Admin\MakerController as AdminMakerController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\PromoController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\Settings\RoleController;
use App\Http\Controllers\Admin\Settings\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Middleware\EnsureAdmin;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin console
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->group(function () {
    /* Admin authentication */
    Route::get('login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AdminAuthController::class, 'login'])->name('login.attempt');
    Route::post('logout', [AdminAuthController::class, 'logout'])->name('logout')->middleware('auth');

    Route::middleware(EnsureAdmin::class)->group(function () {
        Route::view('/', 'admin.dashboard')->name('dashboard');

        /* Makers */
        Route::get('makers', [AdminMakerController::class, 'index'])->name('makers');
        Route::get('makers/data', [AdminMakerController::class, 'data'])->name('makers.data');
        Route::post('makers/bulk-destroy', [AdminMakerController::class, 'bulkDestroy'])->name('makers.bulkDestroy');
        Route::get('makers/{maker}/edit', [AdminMakerController::class, 'edit'])->name('makers.edit');
        Route::post('makers', [AdminMakerController::class, 'store'])->name('makers.store');
        Route::put('makers/{maker}', [AdminMakerController::class, 'update'])->name('makers.update');
        Route::delete('makers/{maker}', [AdminMakerController::class, 'destroy'])->name('makers.destroy');

        /* Categories */
        Route::get('categories', [AdminCategoryController::class, 'index'])->name('categories');
        Route::get('categories/data', [AdminCategoryController::class, 'data'])->name('categories.data');
        Route::post('categories/bulk-destroy', [AdminCategoryController::class, 'bulkDestroy'])->name('categories.bulkDestroy');
        Route::get('categories/{category}/edit', [AdminCategoryController::class, 'edit'])->name('categories.edit');
        Route::post('categories', [AdminCategoryController::class, 'store'])->name('categories.store');
        Route::put('categories/{category}', [AdminCategoryController::class, 'update'])->name('categories.update');
        Route::delete('categories/{category}', [AdminCategoryController::class, 'destroy'])->name('categories.destroy');

        /* Products */
        Route::get('products', [AdminProductController::class, 'index'])->name('products');
        Route::get('products/data', [AdminProductController::class, 'data'])->name('products.data');
        Route::post('products/bulk-destroy', [AdminProductController::class, 'bulkDestroy'])->name('products.bulkDestroy');
        Route::get('products/{product:id}/edit', [AdminProductController::class, 'edit'])->name('products.edit');
        Route::post('products', [AdminProductController::class, 'store'])->name('products.store');
        Route::put('products/{product:id}', [AdminProductController::class, 'update'])->name('products.update');
        Route::delete('products/{product:id}', [AdminProductController::class, 'destroy'])->name('products.destroy');

        /* Hero slider */
        Route::get('sliders', [SliderController::class, 'index'])->name('sliders');
        Route::get('sliders/data', [SliderController::class, 'data'])->name('sliders.data');
        Route::get('sliders/{slider}/edit', [SliderController::class, 'edit'])->name('sliders.edit');
        Route::post('sliders', [SliderController::class, 'store'])->name('sliders.store');
        Route::put('sliders/{slider}', [SliderController::class, 'update'])->name('sliders.update');
        Route::delete('sliders/{slider}', [SliderController::class, 'destroy'])->name('sliders.destroy');

        /* Reviews */
        Route::get('reviews', [ReviewController::class, 'index'])->name('reviews');
        Route::get('reviews/data', [ReviewController::class, 'data'])->name('reviews.data');
        Route::post('reviews/bulk-destroy', [ReviewController::class, 'bulkDestroy'])->name('reviews.bulkDestroy');
        Route::get('reviews/{review}/edit', [ReviewController::class, 'edit'])->name('reviews.edit');
        Route::put('reviews/{review}', [ReviewController::class, 'update'])->name('reviews.update');
        Route::delete('reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');

        /* Promos */
        Route::get('promos', [PromoController::class, 'index'])->name('promos');
        Route::get('promos/data', [PromoController::class, 'data'])->name('promos.data');
        Route::post('promos/bulk-destroy', [PromoController::class, 'bulkDestroy'])->name('promos.bulkDestroy');
        Route::get('promos/{promo}/edit', [PromoController::class, 'edit'])->name('promos.edit');
        Route::post('promos', [PromoController::class, 'store'])->name('promos.store');
        Route::put('promos/{promo}', [PromoController::class, 'update'])->name('promos.update');
        Route::delete('promos/{promo}', [PromoController::class, 'destroy'])->name('promos.destroy');

        Route::prefix('settings')->name('settings.')->group(function () {
            /* Delivery methods */
            Route::get('delivery', [DeliveryMethodController::class, 'index'])->name('delivery');
            Route::get('delivery/data', [DeliveryMethodController::class, 'data'])->name('delivery.data');
            Route::post('delivery/bulk-destroy', [DeliveryMethodController::class, 'bulkDestroy'])->name('delivery.bulkDestroy');
            Route::get('delivery/{delivery}/edit', [DeliveryMethodController::class, 'edit'])->name('delivery.edit');
            Route::post('delivery', [DeliveryMethodController::class, 'store'])->name('delivery.store');
            Route::put('delivery/{delivery}', [DeliveryMethodController::class, 'update'])->name('delivery.update');
            Route::delete('delivery/{delivery}', [DeliveryMethodController::class, 'destroy'])->name('delivery.destroy');

            /* Users */
            Route::get('users', [UserController::class, 'index'])->name('users');
            Route::get('users/data', [UserController::class, 'data'])->name('users.data');
            Route::get('users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
            Route::post('users', [UserController::class, 'store'])->name('users.store');
            Route::put('users/{user}', [UserController::class, 'update'])->name('users.update');
            Route::delete('users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

            /* Roles & permissions */
            Route::get('roles', [RoleController::class, 'index'])->name('roles');
            Route::get('roles/data', [RoleController::class, 'data'])->name('roles.data');
            Route::get('roles/{role}/edit', [RoleController::class, 'edit'])->name('roles.edit');
            Route::post('roles', [RoleController::class, 'store'])->name('roles.store');
            Route::put('roles/{role}', [RoleController::class, 'update'])->name('roles.update');
            Route::delete('roles/{role}', [RoleController::class, 'destroy'])->name('roles.destroy');
        });
    });
});

/*
|--------------------------------------------------------------------------
| Storefront routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/shop', [ShopController::class, 'index'])->name('shop');
Route::get('/collections', [PageController::class, 'collections'])->name('collections');

Route::get('/product/{product}', [ProductController::class, 'show'])->name('product.show');
Route::post('/product/{product}/reviews', [ProductController::class, 'storeReview'])->name('product.reviews.store')->middleware('throttle:12,1');

Route::get('/search', SearchController::class)->name('search');

/* Cart */
Route::get('/cart', [CartController::class, 'index'])->name('cart');
Route::get('/cart/items', [CartController::class, 'items'])->name('cart.items');
Route::post('/cart', [CartController::class, 'store'])->name('cart.add');
Route::patch('/cart/qty', [CartController::class, 'updateQty'])->name('cart.qty');
Route::delete('/cart', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

/* Wishlist */
Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist');
Route::post('/wishlist/toggle', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
Route::post('/wishlist/add-all', [WishlistController::class, 'addAll'])->name('wishlist.addAll');
Route::post('/wishlist/clear', [WishlistController::class, 'clear'])->name('wishlist.clear');

/* Checkout */
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
Route::post('/checkout/promo', [CheckoutController::class, 'applyPromo'])->name('checkout.promo');
Route::delete('/checkout/promo', [CheckoutController::class, 'removePromo'])->name('checkout.promo.remove');
Route::post('/checkout', [CheckoutController::class, 'place'])->name('checkout.place');

/* Orders */
Route::get('/order-confirmation/{orderNumber?}', [OrderController::class, 'confirmation'])->name('order.confirmation');
Route::get('/track', [OrderController::class, 'track'])->name('track');

/* Content pages */
Route::get('/story', [PageController::class, 'story'])->name('story');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [PageController::class, 'contactSubmit'])->name('contact.submit');
Route::get('/faq', [PageController::class, 'faq'])->name('faq');
Route::get('/shipping', [PageController::class, 'shipping'])->name('shipping');
Route::get('/returns', [PageController::class, 'returns'])->name('returns');
Route::get('/privacy', [PageController::class, 'privacy'])->name('privacy');
Route::get('/terms', [PageController::class, 'terms'])->name('terms');

/* Account */
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::get('/account', [PageController::class, 'account'])->middleware('auth')->name('account');
