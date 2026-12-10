<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\CourierController;
use App\Http\Controllers\Admin\CustomerController as AdminCustomerController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DeliveryMethodController;
use App\Http\Controllers\Admin\HomePromoController as AdminHomePromoController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\MakerController as AdminMakerController;
use App\Http\Controllers\Admin\MessageController as AdminMessageController;
use App\Http\Controllers\Admin\NotificationController as AdminNotificationController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\PromoController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\SiteSettingController;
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
use App\Http\Controllers\ProfileController;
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
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('overview/data', [AdminDashboardController::class, 'data'])->name('dashboard.data');

        /* Bell — orders, contact notes and new customers land here */
        Route::get('notifications', [AdminNotificationController::class, 'index'])->name('notifications');
        Route::post('notifications/read-all', [AdminNotificationController::class, 'readAll'])->name('notifications.readAll');
        Route::get('notifications/{notification}', [AdminNotificationController::class, 'open'])->name('notifications.open');
        Route::post('notifications/{notification}/read', [AdminNotificationController::class, 'read'])->name('notifications.read');
        Route::delete('notifications/{notification}', [AdminNotificationController::class, 'destroy'])->name('notifications.destroy');

        /* Contact messages */
        Route::get('messages', [AdminMessageController::class, 'index'])->name('messages');
        Route::get('messages/data', [AdminMessageController::class, 'data'])->name('messages.data');
        Route::post('messages/bulk-destroy', [AdminMessageController::class, 'bulkDestroy'])->name('messages.bulkDestroy');
        Route::post('messages/bulk-status', [AdminMessageController::class, 'bulkStatus'])->name('messages.bulkStatus');
        Route::get('messages/{message}', [AdminMessageController::class, 'show'])->name('messages.show');
        Route::post('messages/{message}/toggle', [AdminMessageController::class, 'toggle'])->name('messages.toggle');
        Route::delete('messages/{message}', [AdminMessageController::class, 'destroy'])->name('messages.destroy');

        /* Orders */
        Route::get('orders', [AdminOrderController::class, 'index'])->name('orders');
        Route::get('orders/data', [AdminOrderController::class, 'data'])->name('orders.data');
        Route::post('orders/bulk-destroy', [AdminOrderController::class, 'bulkDestroy'])->name('orders.bulkDestroy');
        Route::post('orders/bulk-status', [AdminOrderController::class, 'bulkStatus'])->name('orders.bulkStatus');
        Route::get('orders/{order:order_number}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::put('orders/{order:order_number}', [AdminOrderController::class, 'update'])->name('orders.update');
        Route::patch('orders/{order:order_number}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
        Route::delete('orders/{order:order_number}', [AdminOrderController::class, 'destroy'])->name('orders.destroy');

        /* Customers */
        Route::get('customers', [AdminCustomerController::class, 'index'])->name('customers');
        Route::get('customers/data', [AdminCustomerController::class, 'data'])->name('customers.data');
        Route::post('customers/bulk-destroy', [AdminCustomerController::class, 'bulkDestroy'])->name('customers.bulkDestroy');
        Route::post('customers/bulk-status', [AdminCustomerController::class, 'bulkStatus'])->name('customers.bulkStatus');
        Route::get('customers/{customer}/edit', [AdminCustomerController::class, 'edit'])->name('customers.edit');
        Route::post('customers', [AdminCustomerController::class, 'store'])->name('customers.store');
        Route::put('customers/{customer}', [AdminCustomerController::class, 'update'])->name('customers.update');
        Route::patch('customers/{customer}/status', [AdminCustomerController::class, 'updateStatus'])->name('customers.status');
        Route::delete('customers/{customer}', [AdminCustomerController::class, 'destroy'])->name('customers.destroy');

        /* Home page promo sections */
        Route::get('home-promos', [AdminHomePromoController::class, 'index'])->name('homePromos');
        Route::get('home-promos/data', [AdminHomePromoController::class, 'data'])->name('homePromos.data');
        Route::post('home-promos/bulk-destroy', [AdminHomePromoController::class, 'bulkDestroy'])->name('homePromos.bulkDestroy');
        Route::post('home-promos/bulk-status', [AdminHomePromoController::class, 'bulkStatus'])->name('homePromos.bulkStatus');
        Route::get('home-promos/{promo}/edit', [AdminHomePromoController::class, 'edit'])->name('homePromos.edit');
        Route::post('home-promos', [AdminHomePromoController::class, 'store'])->name('homePromos.store');
        Route::put('home-promos/{promo}', [AdminHomePromoController::class, 'update'])->name('homePromos.update');
        Route::delete('home-promos/{promo}', [AdminHomePromoController::class, 'destroy'])->name('homePromos.destroy');

        /* Studio gallery — "Real Creations, Real Moments" */
        Route::get('gallery', [AdminGalleryController::class, 'index'])->name('gallery');
        Route::get('gallery/data', [AdminGalleryController::class, 'data'])->name('gallery.data');
        Route::post('gallery/bulk-destroy', [AdminGalleryController::class, 'bulkDestroy'])->name('gallery.bulkDestroy');
        Route::post('gallery/bulk-status', [AdminGalleryController::class, 'bulkStatus'])->name('gallery.bulkStatus');
        Route::get('gallery/{item}/edit', [AdminGalleryController::class, 'edit'])->name('gallery.edit');
        Route::post('gallery', [AdminGalleryController::class, 'store'])->name('gallery.store');
        Route::put('gallery/{item}', [AdminGalleryController::class, 'update'])->name('gallery.update');
        Route::delete('gallery/{item}', [AdminGalleryController::class, 'destroy'])->name('gallery.destroy');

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
            /* Website identity, contact + socials */
            Route::get('website', [SiteSettingController::class, 'index'])->name('website');
            Route::post('website', [SiteSettingController::class, 'update'])->name('website.update');

            /* Couriers — SteadFast and friends */
            Route::get('courier', [CourierController::class, 'index'])->name('courier');
            Route::post('courier/bulk-destroy', [CourierController::class, 'bulkDestroy'])->name('courier.bulkDestroy');
            Route::post('courier/send', [CourierController::class, 'send'])->name('courier.send');
            Route::get('courier/{courier}/edit', [CourierController::class, 'edit'])->name('courier.edit');
            Route::post('courier/{courier}/test', [CourierController::class, 'test'])->name('courier.test');
            Route::post('courier/{courier}/default', [CourierController::class, 'makeDefault'])->name('courier.default');
            Route::post('courier', [CourierController::class, 'store'])->name('courier.store');
            Route::put('courier/{courier}', [CourierController::class, 'update'])->name('courier.update');
            Route::delete('courier/{courier}', [CourierController::class, 'destroy'])->name('courier.destroy');
            Route::post('courier/{order:order_number}/refresh', [CourierController::class, 'refresh'])->name('courier.refresh');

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

// collections was retired in favour of the shop grid
Route::redirect('/collections', '/shop')->name('collections');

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
// the story page was retired; keep old links pointing somewhere useful
Route::redirect('/story', '/contact')->name('story');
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

Route::middleware('auth')->group(function () {
    Route::get('/account/profile', [ProfileController::class, 'edit'])->name('account.profile');
    Route::put('/account/profile', [ProfileController::class, 'update'])->name('account.profile.update');
});
