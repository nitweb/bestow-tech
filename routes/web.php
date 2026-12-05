<?php

use App\Http\Controllers\Frontend\AccountController;
use App\Http\Controllers\Frontend\AddressController;
use App\Http\Controllers\Frontend\CatalogController;
use App\Http\Controllers\Frontend\EnquiryController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\OrderController;
use App\Http\Controllers\Frontend\PageController;
use App\Http\Controllers\Frontend\SeoController;
use App\Http\Controllers\Frontend\ShopController;
use App\Http\Controllers\Frontend\ShoppingController;
use Illuminate\Support\Facades\Route;

Route::controller(HomeController::class)
->as('frontend.')
->group(function () {
    Route::get('/', 'Index')->name('home');
});

Route::get('/catalog.json', [CatalogController::class, 'Feed'])->name('frontend.catalog');

Route::get('/sitemap.xml', [SeoController::class, 'Sitemap'])->name('frontend.sitemap');
Route::get('/robots.txt', [SeoController::class, 'Robots'])->name('frontend.robots');

Route::controller(PageController::class)
->as('frontend.')
->group(function () {
    Route::get('/about-us', 'About')->name('about');
    Route::get('/contact-us', 'Contact')->name('contact');
    Route::get('/stores', 'Stores')->name('stores');
    Route::get('/service-center', 'ServiceCenter')->name('service');
    Route::get('/faq', 'Faq')->name('faq');
    Route::get('/privacy-policy', 'Privacy')->name('privacy');
    Route::get('/terms-and-conditions', 'Terms')->name('terms');
    Route::get('/return-policy', 'Returns')->name('returns');
    Route::get('/warranty-policy', 'Warranty')->name('warranty');
    Route::get('/delivery-information', 'Delivery')->name('delivery');
    Route::get('/emi-information', 'Emi')->name('emi');
    Route::get('/reviews', 'Reviews')->name('reviews');
    Route::get('/page/{slug}', 'Custom')->where('slug', '[a-z0-9-]+')->name('page');
});

Route::controller(ShopController::class)
->as('frontend.')
->group(function () {
    Route::get('/categories', 'Categories')->name('categories');
    Route::get('/brands', 'Brands')->name('brands');
    Route::get('/offers', 'Offers')->name('offers');
    Route::get('/deals', 'Deals')->name('deals');
    Route::get('/new-arrivals', 'NewArrivals')->name('new_arrivals');
    Route::get('/best-sellers', 'BestSellers')->name('best_sellers');
    Route::get('/laptop-finder', 'LaptopFinder')->name('laptop_finder');
    Route::get('/pc-builder', 'PcBuilder')->name('pc_builder');
    Route::get('/cart', 'Cart')->name('cart');
    Route::get('/checkout', 'Checkout')->name('checkout');
    Route::get('/wishlist', 'Wishlist')->name('wishlist');
    Route::get('/compare', 'Compare')->name('compare');
    Route::get('/track-order', 'TrackOrder')->name('track_order');
    Route::get('/search', 'Search')->name('search');
    Route::get('/shop', 'Shop')->name('shop');
    Route::get('/category/{category}/{subcategory?}', 'Category')->name('category');
    Route::get('/brand/{brand}', 'Brand')->name('brand');
    Route::get('/product/{product}', 'Product')->name('product');
    Route::get('/campaign/{campaign?}', 'Campaign')->name('campaign');
});

Route::middleware(['auth:web', 'customer.active'])
->prefix('account')
->as('frontend.account.')
->group(function () {
    Route::controller(AccountController::class)->group(function () {
        Route::get('/', 'Dashboard')->name('dashboard');
        Route::delete('/', 'Destroy')->name('destroy');
        Route::get('/profile', 'Profile')->name('profile');
        Route::get('/profile/edit', 'ProfileEdit')->name('profile.edit');
        Route::patch('/profile', 'ProfileUpdate')->name('profile.update');
        Route::post('/avatar', 'AvatarStore')->name('avatar.store');
        Route::delete('/avatar', 'AvatarDelete')->name('avatar.delete');
        Route::get('/orders', 'Orders')->name('orders');
        Route::get('/orders/{order}', 'OrderDetail')->where('order', '[A-Za-z0-9-]+')->name('orders.show');
        Route::get('/settings', 'Settings')->name('settings');
        Route::patch('/settings', 'SettingsUpdate')->name('settings.update');
    });

    Route::controller(AddressController::class)->prefix('addresses')->group(function () {
        Route::get('/', 'Index')->name('addresses');
        Route::post('/', 'Store')->name('addresses.store');
        Route::patch('/{address}', 'Update')->whereNumber('address')->name('addresses.update');
        Route::patch('/{address}/default', 'MakeDefault')->whereNumber('address')->name('addresses.default');
        Route::delete('/{address}', 'Delete')->whereNumber('address')->name('addresses.delete');
    });
});

Route::controller(ShoppingController::class)
->as('frontend.')
->group(function () {
    Route::post('/cart/quote', 'Quote')->middleware('throttle:120,1')->name('cart.quote');

    Route::middleware(['auth:web', 'throttle:120,1,lists'])->group(function () {
        Route::put('/shop/lists', 'ListsUpdate')->name('lists.update');
        Route::post('/shop/lists/merge', 'ListsMerge')->name('lists.merge');
    });
});

Route::post('/enquiries/{type}', [EnquiryController::class, 'Store'])
    ->whereIn('type', ['contact', 'complaint', 'newsletter'])
    ->middleware('throttle:6,1,enquiries')
    ->name('frontend.enquiry.store');

Route::controller(OrderController::class)
->as('frontend.')
->group(function () {
    Route::post('/orders', 'Store')->middleware('throttle:10,1,orders')->name('order.store');
    Route::post('/track-order/lookup', 'Track')->middleware('throttle:15,1,track')->name('order.track');
    Route::get('/order-success/{order?}', 'Success')->where('order', '[A-Za-z0-9-]+')->name('order.success');
});

/* Addresses used by the framework's auth redirects. */
Route::get('/dashboard', fn () => redirect()->route('frontend.account.dashboard'))->middleware('auth:web')->name('dashboard');
Route::get('/profile', fn () => redirect()->route('frontend.account.profile'));

require __DIR__.'/auth.php';
