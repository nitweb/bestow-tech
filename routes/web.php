<?php

use App\Http\Controllers\Frontend\AccountController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\PageController;
use App\Http\Controllers\Frontend\ShopController;
use App\Http\Controllers\ProfileController;
use App\Support\Storefront;
use Illuminate\Support\Facades\Route;

Route::controller(HomeController::class)
->as('frontend.')
->group(function () {
    Route::get('/', 'Index')->name('home');
});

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
    Route::get('/order-success/{order?}', 'OrderSuccess')->where('order', '[A-Za-z0-9-]+')->name('order.success');
});

/* Account screens are still the browser-only preview. Real customer accounts arrive in Phase 5. */
Route::controller(AccountController::class)
->prefix('account')
->as('frontend.account.')
->group(function () {
    Route::get('/', 'Dashboard')->name('dashboard');
    Route::get('/profile', 'Profile')->name('profile');
    Route::get('/profile/edit', 'ProfileEdit')->name('profile.edit');
    Route::get('/addresses', 'Addresses')->name('addresses');
    Route::get('/orders', 'Orders')->name('orders');
    Route::get('/settings', 'Settings')->name('settings');
    Route::get('/orders/{order}', 'OrderDetail')->where('order', '[A-Za-z0-9-]+')->name('orders.show');
});

if (app()->environment('local', 'testing')) {
    Route::get('/preview', fn () => Storefront::view('preview'))->name('frontend.preview');
}

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/admin/dashboard', function () {
    return view('admin.dashboard.index');
})->middleware(['auth:admin', 'verified'])->name('admin.dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
