<?php

use App\Http\Controllers\AuthController;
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
| Storefront routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/shop', [ShopController::class, 'index'])->name('shop');
Route::get('/collections', [PageController::class, 'collections'])->name('collections');

Route::get('/product/{product}', [ProductController::class, 'show'])->name('product.show');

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
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::get('/account', [PageController::class, 'account'])->middleware('auth')->name('account');
