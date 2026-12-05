<?php

use App\Http\Controllers\Admin\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Admin\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Admin\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Admin\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Admin\Auth\NewPasswordController;
use App\Http\Controllers\Admin\Auth\PasswordController;
use App\Http\Controllers\Admin\Auth\PasswordResetLinkController;
use App\Http\Controllers\Admin\Auth\VerifyEmailController;
use App\Http\Controllers\Admin\AccountController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\EnquiryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DeliveryZoneController;
use App\Http\Controllers\Admin\RoleController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest:admin')
->prefix('admin')
->as('admin.')
->group(function () {
    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('login', [AuthenticatedSessionController::class, 'store']);

    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');

    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
        ->name('password.email');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');

    Route::post('reset-password', [NewPasswordController::class, 'store'])
        ->name('password.store');
});

Route::middleware(['auth:admin', 'admin.active'])
->prefix('admin')
->as('admin.')
->group(function () {
    Route::get('verify-email', EmailVerificationPromptController::class)
        ->name('verification.notice');

    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
        ->name('password.confirm');

    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

    Route::put('password', [PasswordController::class, 'update'])->name('password.update');

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});

Route::redirect('/admin', '/admin/dashboard');

Route::middleware(['auth:admin', 'admin.active'])
->prefix('admin')
->as('admin.')
->group(function () {
    Route::get('dashboard', [DashboardController::class, 'Index'])->name('dashboard');

    Route::controller(AccountController::class)
    ->prefix('account')
    ->as('account.')
    ->group(function () {
        Route::get('/', 'AccountEdit')->name('edit');
        Route::patch('/', 'AccountUpdate')->name('update');
        Route::put('password', 'PasswordUpdate')->name('password');
    });

    Route::controller(ProductController::class)
    ->middleware('permission:products.manage')
    ->prefix('products')
    ->as('product.')
    ->group(function () {
        Route::get('/', 'ProductList')->name('list');
        Route::get('add', 'ProductAdd')->name('add');
        Route::post('/', 'ProductStore')->name('store');
        Route::get('{product}/edit', 'ProductEdit')->name('edit');
        Route::patch('{product}', 'ProductUpdate')->name('update');
        Route::delete('{product}', 'ProductDelete')->name('delete');
    });

    Route::controller(CategoryController::class)
    ->middleware('permission:categories.manage')
    ->prefix('categories')
    ->as('category.')
    ->group(function () {
        Route::get('/', 'CategoryList')->name('list');
        Route::get('add', 'CategoryAdd')->name('add');
        Route::post('/', 'CategoryStore')->name('store');
        Route::get('{category}/edit', 'CategoryEdit')->name('edit');
        Route::patch('{category}', 'CategoryUpdate')->name('update');
        Route::delete('{category}', 'CategoryDelete')->name('delete');
    });

    Route::controller(BrandController::class)
    ->middleware('permission:brands.manage')
    ->prefix('brands')
    ->as('brand.')
    ->group(function () {
        Route::get('/', 'BrandList')->name('list');
        Route::get('add', 'BrandAdd')->name('add');
        Route::post('/', 'BrandStore')->name('store');
        Route::get('{brand}/edit', 'BrandEdit')->name('edit');
        Route::patch('{brand}', 'BrandUpdate')->name('update');
        Route::delete('{brand}', 'BrandDelete')->name('delete');
    });

    Route::controller(CustomerController::class)
    ->prefix('customers')
    ->as('customer.')
    ->group(function () {
        Route::get('/', 'CustomerList')->middleware('permission:customers.view')->name('list');
        Route::get('{customer}', 'CustomerShow')->middleware('permission:customers.view')->name('show');
        Route::patch('{customer}/status', 'CustomerStatus')->middleware('permission:customers.manage')->name('status');
    });

    Route::controller(OrderController::class)
    ->middleware('permission:orders.manage')
    ->prefix('orders')
    ->as('order.')
    ->group(function () {
        Route::get('/', 'OrderList')->name('list');
        Route::get('{order}', 'OrderShow')->name('show');
        Route::get('{order}/invoice', 'OrderInvoice')->name('invoice');
        Route::patch('{order}/status', 'OrderStatus')->name('status');
        Route::patch('{order}/payment', 'OrderPayment')->name('payment');
        Route::patch('{order}/cancel', 'OrderCancel')->name('cancel');
    });

    Route::controller(CouponController::class)
    ->middleware('permission:marketing.manage')
    ->prefix('coupons')
    ->as('coupon.')
    ->group(function () {
        Route::get('/', 'CouponList')->name('list');
        Route::get('add', 'CouponAdd')->name('add');
        Route::post('/', 'CouponStore')->name('store');
        Route::get('{coupon}/edit', 'CouponEdit')->name('edit');
        Route::patch('{coupon}', 'CouponUpdate')->name('update');
        Route::delete('{coupon}', 'CouponDelete')->name('delete');
    });

    Route::controller(BannerController::class)
    ->middleware('permission:content.manage')
    ->prefix('banners')
    ->as('banner.')
    ->group(function () {
        Route::get('/', 'BannerList')->name('list');
        Route::get('add', 'BannerAdd')->name('add');
        Route::post('/', 'BannerStore')->name('store');
        Route::get('{banner}/edit', 'BannerEdit')->name('edit');
        Route::patch('{banner}', 'BannerUpdate')->name('update');
        Route::delete('{banner}', 'BannerDelete')->name('delete');
    });

    Route::controller(PageController::class)
    ->middleware('permission:content.manage')
    ->prefix('pages')
    ->as('page.')
    ->group(function () {
        Route::get('/', 'PageList')->name('list');
        Route::get('add', 'PageAdd')->name('add');
        Route::post('/', 'PageStore')->name('store');
        Route::get('{page}/edit', 'PageEdit')->name('edit');
        Route::patch('{page}', 'PageUpdate')->name('update');
        Route::delete('{page}', 'PageDelete')->name('delete');
    });

    Route::controller(SettingController::class)
    ->middleware('permission:settings.manage')
    ->prefix('settings')
    ->as('setting.')
    ->group(function () {
        Route::get('/', 'SettingEdit')->name('edit');
        Route::patch('/', 'SettingUpdate')->name('update');
    });

    Route::controller(EnquiryController::class)
    ->middleware('permission:enquiries.manage')
    ->prefix('messages')
    ->as('enquiry.')
    ->group(function () {
        Route::get('/', 'EnquiryList')->name('list');
        Route::get('{enquiry}', 'EnquiryShow')->name('show');
        Route::patch('{enquiry}', 'EnquiryHandle')->name('handle');
        Route::delete('{enquiry}', 'EnquiryDelete')->name('delete');
    });

    Route::controller(DeliveryZoneController::class)
    ->middleware('permission:settings.manage')
    ->prefix('delivery')
    ->as('delivery.')
    ->group(function () {
        Route::get('/', 'ZoneList')->name('list');
        Route::patch('{zone}', 'ZoneUpdate')->name('update');
    });

    Route::middleware('super')->group(function () {
        Route::controller(AdminUserController::class)
        ->prefix('admins')
        ->as('admins.')
        ->group(function () {
            Route::get('/', 'AdminList')->name('list');
            Route::get('add', 'AdminAdd')->name('add');
            Route::post('/', 'AdminStore')->name('store');
            Route::get('{admin}/edit', 'AdminEdit')->name('edit');
            Route::patch('{admin}', 'AdminUpdate')->name('update');
            Route::delete('{admin}', 'AdminDelete')->name('delete');
        });

        Route::controller(RoleController::class)
        ->prefix('roles')
        ->as('roles.')
        ->group(function () {
            Route::get('/', 'RoleList')->name('list');
            Route::get('add', 'RoleAdd')->name('add');
            Route::post('/', 'RoleStore')->name('store');
            Route::get('{role}/edit', 'RoleEdit')->name('edit');
            Route::patch('{role}', 'RoleUpdate')->name('update');
            Route::delete('{role}', 'RoleDelete')->name('delete');
        });
    });
});
