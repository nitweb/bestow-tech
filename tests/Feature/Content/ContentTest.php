<?php

use App\Models\Admin;
use App\Models\Banner;
use App\Models\Page;
use App\Models\Role;
use Database\Seeders\Admin\RolePermissionSeeder;
use Database\Seeders\DemoCatalogSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    $this->withoutVite();
    $this->seed([RolePermissionSeeder::class, DemoCatalogSeeder::class]);
});

function staff(string $role): Admin
{
    return Admin::create(['name' => 'Staff', 'email' => $role.'@example.test', 'password' => 'secret-password', 'role_id' => Role::where('slug', $role)->value('id')]);
}

function superStaff(): Admin
{
    return Admin::create(['name' => 'Boss', 'email' => 'boss@example.test', 'password' => 'secret-password', 'role_id' => Role::where('slug', 'super-admin')->value('id')]);
}

function bannerData(array $overrides = []): array
{
    return $overrides + ['placement' => 'hero', 'title' => 'Eid offers', 'link' => '/offers', 'tone' => 'sand', 'sort' => 0, 'is_active' => '1'];
}

it('shows the design banners on the home page and hides disabled ones', function () {
    $this->get('/')->assertSee('Custom PC studio')->assertSee('Printers and projectors for teams');

    Banner::where('eyebrow', 'Custom PC studio')->update(['is_active' => false]);

    $this->get('/')->assertDontSee('Custom PC studio');
});

it('lets a content editor add a banner with an uploaded image', function () {
    Storage::fake('public');

    $this->actingAs(staff('content-editor'), 'admin')
        ->post('/admin/banners', bannerData(['image' => UploadedFile::fake()->image('eid.jpg')]))
        ->assertRedirect(route('admin.banner.list'));

    $this->get('/')->assertSee('Eid offers');
});

it('rejects banner links that could run a script or leave the site unnoticed', function (string $link) {
    Storage::fake('public');

    $this->actingAs(staff('content-editor'), 'admin')
        ->post('/admin/banners', bannerData(['link' => $link, 'image' => UploadedFile::fake()->image('x.jpg')]))
        ->assertSessionHasErrors('link');
})->with(['javascript:alert(1)', '//evil.example', 'http://plain.example']);

it('keeps the designed policy text until new text is written, and strips HTML from it', function () {
    $this->get('/privacy-policy')->assertSee('Information We Collect');

    $page = Page::where('slug', 'privacy-policy')->first();

    $this->actingAs(staff('content-editor'), 'admin')
        ->patch('/admin/pages/'.$page->id, ['title' => 'Our Privacy Promise', 'body' => "## What we keep\n\nOnly your orders. <script>alert(1)</script> [bad](javascript:alert(2))"])
        ->assertRedirect(route('admin.page.list'));

    $this->get('/privacy-policy')->assertSee('Our Privacy Promise')->assertSee('What we keep')
        ->assertDontSee('<script>alert(1)', false)->assertDontSee('javascript:alert(2)', false)->assertDontSee('Information We Collect');
});

it('shows edited questions on the FAQ page', function () {
    Page::where('slug', 'faq')->update(['body' => "## Do you sell used parts?\n\nNo, only new ones."]);

    $this->get('/faq')->assertSee('Do you sell used parts?')->assertSee('No, only new ones.');
});

it('publishes custom pages and links them in the footer', function () {
    $this->actingAs(staff('content-editor'), 'admin')
        ->post('/admin/pages', ['title' => 'Corporate Sales', 'body' => '## Bulk orders', 'is_published' => '1', 'show_in_footer' => '1'])
        ->assertRedirect(route('admin.page.list'));

    $this->get('/page/corporate-sales')->assertOk()->assertSee('Bulk orders');
    $this->get('/')->assertSee('/page/corporate-sales');

    Page::where('slug', 'corporate-sales')->update(['is_published' => false]);

    $this->get('/page/corporate-sales')->assertNotFound();
    $this->get('/')->assertDontSee('/page/corporate-sales');
});

it('does not delete built-in pages', function () {
    $page = Page::where('slug', 'faq')->first();

    $this->actingAs(staff('content-editor'), 'admin')->delete('/admin/pages/'.$page->id);

    expect($page->fresh())->not->toBeNull();
});

it('applies saved site settings to the storefront', function () {
    $this->actingAs(superStaff(), 'admin')
        ->patch('/admin/settings', ['phone_primary' => '01800000000', 'email' => 'shop@example.test', 'footer_note' => 'Trade licence on request'])
        ->assertSessionHasNoErrors();

    $this->get('/')->assertSee('01800000000')->assertSee('shop@example.test')->assertSee('Trade licence on request');
});

it('keeps content and settings screens behind their permissions', function () {
    $this->actingAs(staff('order-manager'), 'admin');

    $this->get('/admin/banners')->assertForbidden();
    $this->get('/admin/pages')->assertForbidden();
    $this->get('/admin/settings')->assertForbidden();
});

it('opens every content screen for an administrator', function () {
    $this->actingAs(superStaff(), 'admin');

    foreach (['/admin/banners', '/admin/banners/add', '/admin/banners/'.Banner::value('id').'/edit', '/admin/pages', '/admin/pages/add', '/admin/pages/'.Page::value('id').'/edit', '/admin/settings'] as $url) {
        $this->get($url)->assertOk();
    }
});

it('no longer shows preview or demo controls', function () {
    $this->get('/preview')->assertNotFound();
    $this->get('/')->assertDontSee('Preview build');
});
