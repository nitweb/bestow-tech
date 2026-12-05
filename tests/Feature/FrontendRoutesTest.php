<?php

use App\Models\Admin;
use App\Models\User;

beforeEach(function () {
    $this->withoutVite();
    $this->seed(Database\Seeders\DemoCatalogSeeder::class);
});

it('renders every storefront page', function (string $url) {
    $this->get($url)->assertOk()->assertSee('Bestow Tech');
})->with([
    '/', '/about-us', '/contact-us', '/stores', '/service-center', '/faq', '/privacy-policy',
    '/terms-and-conditions', '/return-policy', '/warranty-policy', '/delivery-information',
    '/emi-information', '/reviews', '/shop', '/categories', '/category/laptop',
    '/category/laptop/ultrabook', '/brands', '/brand/asus', '/product/asus-zenbook-14-oled-ux3405',
    '/search?q=asus', '/offers', '/deals', '/new-arrivals', '/best-sellers', '/campaign',
    '/campaign/campus', '/laptop-finder', '/pc-builder', '/cart', '/checkout', '/order-success',
    '/wishlist', '/compare', '/track-order', '/login', '/register', '/forgot-password',
    '/account', '/account/profile', '/account/profile/edit', '/account/addresses',
    '/account/orders', '/account/orders/BTDEMO003', '/account/settings',
]);

it('returns the storefront 404 page for unknown records', function (string $url) {
    $this->get($url)->assertNotFound()->assertSee('Page Not Found');
})->with(['/nope', '/product/nope', '/category/nope', '/category/laptop/nope', '/brand/nope', '/campaign/nope']);

it('renders product details on the server', function () {
    $this->get('/product/asus-zenbook-14-oled-ux3405')
        ->assertSee('<title>Asus Zenbook 14 OLED UX3405 | Bestow Tech BD</title>', false)
        ->assertSee('Intel Core Ultra 7');
});

it('redirects numeric product links to the slug', function () {
    $this->get('/product/'.App\Models\Product::where('slug', 'asus-zenbook-14-oled-ux3405')->value('id'))->assertRedirect('/product/asus-zenbook-14-oled-ux3405')->assertStatus(301);
});

it('does not allow public admin registration', function () {
    $this->get('/admin/register')->assertNotFound();
    $this->post('/admin/register')->assertNotFound();
});

it('redirects a signed-in customer away from the login page', function () {
    $this->actingAs(User::factory()->create())->get('/login')->assertRedirect(route('dashboard'));
});

it('redirects a signed-in admin away from the admin login page', function () {
    $admin = Admin::create(['name' => 'Test', 'email' => 'admin@example.test', 'password' => 'secret-password']);

    $this->actingAs($admin, 'admin')->get('/admin/login')->assertRedirect(route('admin.dashboard'));
});
