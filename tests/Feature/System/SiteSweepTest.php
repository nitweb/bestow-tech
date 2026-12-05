<?php

use App\Models\Admin;
use App\Models\Banner;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Enquiry;
use App\Models\Page;
use App\Models\Product;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\Admin\RolePermissionSeeder;
use Database\Seeders\DemoCatalogSeeder;
use Illuminate\Support\Facades\Route;

/* Whole-site checks: every page opens, every internal link and file exists, every private route is locked. */

beforeEach(function () {
    $this->withoutVite();
    $this->seed([RolePermissionSeeder::class, DemoCatalogSeeder::class]);
});

const PUBLIC_PAGES = [
    '/', '/about-us', '/contact-us', '/stores', '/service-center', '/faq', '/privacy-policy', '/terms-and-conditions',
    '/return-policy', '/warranty-policy', '/delivery-information', '/emi-information', '/reviews', '/categories', '/brands',
    '/offers', '/deals', '/new-arrivals', '/best-sellers', '/laptop-finder', '/pc-builder', '/cart', '/checkout', '/wishlist',
    '/compare', '/track-order', '/search?q=asus', '/shop', '/campaign', '/campaign/campus', '/campaign/office', '/login',
    '/register', '/forgot-password', '/admin/login', '/admin/forgot-password', '/sitemap.xml', '/robots.txt', '/catalog.json',
];

/** Addresses on this site that a page links to or loads. */
function localReferences(string $html): array
{
    preg_match_all('#\s(?:href|src)="([^"]+)"#', $html, $matches);

    return collect($matches[1])
        ->map(fn ($u) => html_entity_decode($u))
        ->map(fn ($u) => str_starts_with($u, url('/')) ? (substr($u, strlen(url('/'))) ?: '/') : $u)
        ->filter(fn ($u) => str_starts_with($u, '/') && ! str_starts_with($u, '//'))
        ->map(fn ($u) => strtok($u, '#'))
        ->filter()->unique()->values()->all();
}

function rootAdmin(): Admin
{
    return Admin::create(['name' => 'Root', 'email' => 'root@example.test', 'password' => 'secret-password', 'role_id' => Role::where('slug', 'super-admin')->value('id')]);
}

/** @return array<int, \Illuminate\Routing\Route> */
function adminRoutes(): array
{
    return array_values(array_filter(iterator_to_array(Route::getRoutes()), fn ($r) => str_starts_with($r->uri(), 'admin/')));
}

function addressOf($route): string
{
    return '/'.preg_replace('/\{[^}]+\}/', '999999', $route->uri());
}

it('opens every public page', function () {
    $failed = [];

    foreach (PUBLIC_PAGES as $path) {
        $status = $this->get($path)->getStatusCode();

        if ($status !== 200) {
            $failed[$path] = $status;
        }
    }

    expect($failed)->toBe([]);
});

it('has no broken internal links or missing files', function () {
    $links = [];

    foreach (PUBLIC_PAGES as $path) {
        foreach (localReferences((string) $this->get($path)->getContent()) as $link) {
            $links[$link] ??= $path;
        }
    }

    $broken = [];

    foreach ($links as $link => $foundOn) {
        $file = public_path(ltrim(strtok($link, '?'), '/'));

        if (preg_match('#^/(assets|build)/#', $link)) {
            if (! is_file($file)) {
                $broken[$link] = "missing file, used on {$foundOn}";
            }
        } elseif (! str_starts_with($link, '/storage/')) {
            $status = $this->get($link)->getStatusCode();

            if ($status >= 400) {
                $broken[$link] = "{$status}, linked from {$foundOn}";
            }
        }
    }

    expect($broken)->toBe([]);
});

it('opens every address in the sitemap and has every catalog picture', function () {
    preg_match_all('#<loc>([^<]+)</loc>#', $this->get('/sitemap.xml')->getContent(), $matches);
    $failed = [];

    foreach ($matches[1] as $url) {
        $status = $this->get(html_entity_decode($url))->getStatusCode();

        if ($status !== 200) {
            $failed[$url] = $status;
        }
    }

    foreach ($this->get('/catalog.json')->json('products') as $product) {
        foreach ($product['images'] as $image) {
            if (str_starts_with($image, '/assets/') && ! is_file(public_path(ltrim($image, '/')))) {
                $failed[$image] = 'missing picture';
            }
        }
    }

    expect($matches[1])->not->toBeEmpty()->and($failed)->toBe([]);
});

it('sends signed-out visitors away from every private admin route', function () {
    $open = [];

    foreach (adminRoutes() as $route) {
        if (in_array('guest:admin', $route->gatherMiddleware(), true)) {
            continue;
        }

        $response = $this->call($route->methods()[0], addressOf($route));

        if ($response->getStatusCode() !== 302 || ! str_contains((string) $response->headers->get('Location'), '/admin/login')) {
            $open[$route->methods()[0].' '.$route->uri()] = $response->getStatusCode();
        }
    }

    expect($open)->toBe([]);
});

it('guards every admin module with a permission', function () {
    $role = Role::create(['name' => 'Nobody', 'slug' => 'nobody']);
    $admin = Admin::create(['name' => 'Nobody', 'email' => 'nobody@example.test', 'password' => 'secret-password', 'role_id' => $role->id]);

    // Pages every signed-in staff member may use.
    $shared = '#^admin/(dashboard|account|login|logout|password|confirm-password|verify-email|email/|forgot-password|reset-password)#';
    $open = [];

    foreach (adminRoutes() as $route) {
        if (preg_match($shared, $route->uri())) {
            continue;
        }

        // A record that does not exist may answer "not found" before the permission check.
        $status = $this->actingAs($admin, 'admin')->call($route->methods()[0], addressOf($route))->getStatusCode();

        if (! in_array($status, str_contains($route->uri(), '{') ? [403, 404] : [403], true)) {
            $open[$route->methods()[0].' '.$route->uri()] = $status;
        }

        $guards = array_filter($route->gatherMiddleware(), fn ($m) => is_string($m) && ($m === 'super' || str_starts_with($m, 'permission:')));

        if (! $guards) {
            $open[$route->uri()] = 'no permission rule';
        }
    }

    expect($open)->toBe([]);
});

it('opens every admin screen for the super admin', function () {
    $admin = rootAdmin();
    $coupon = Coupon::query()->first();
    $enquiry = Enquiry::create(['type' => 'contact', 'name' => 'A', 'message' => 'Hello there']);
    $customer = User::factory()->create();

    $paths = [
        '/admin/dashboard', '/admin/account',
        '/admin/products', '/admin/products/add', '/admin/products/'.Product::first()->getRouteKey().'/edit',
        '/admin/categories', '/admin/categories/add', '/admin/categories/'.Category::first()->getRouteKey().'/edit',
        '/admin/brands', '/admin/brands/add', '/admin/brands/'.Brand::first()->getRouteKey().'/edit',
        '/admin/customers', '/admin/customers/'.$customer->getRouteKey(),
        '/admin/orders', '/admin/coupons', '/admin/coupons/add',
        '/admin/banners', '/admin/banners/add', '/admin/banners/'.Banner::first()->getRouteKey().'/edit',
        '/admin/pages', '/admin/pages/add', '/admin/pages/'.Page::first()->getRouteKey().'/edit',
        '/admin/settings', '/admin/messages', '/admin/messages/'.$enquiry->id, '/admin/delivery',
        '/admin/admins', '/admin/admins/add', '/admin/admins/'.$admin->getRouteKey().'/edit',
        '/admin/roles', '/admin/roles/add', '/admin/roles/'.Role::where('slug', '!=', 'super-admin')->first()->getRouteKey().'/edit',
    ];

    if ($coupon) {
        $paths[] = '/admin/coupons/'.$coupon->getRouteKey().'/edit';
    }

    $failed = [];

    foreach ($paths as $path) {
        $status = $this->actingAs($admin, 'admin')->get($path)->getStatusCode();

        if ($status !== 200) {
            $failed[$path] = $status;
        }
    }

    expect($failed)->toBe([]);
});

it('locks the customer account pages and opens them after sign-in', function () {
    $pages = ['/account', '/account/profile', '/account/profile/edit', '/account/orders', '/account/addresses', '/account/settings'];

    foreach ($pages as $path) {
        $this->get($path)->assertRedirect(route('login'));
    }

    $customer = User::factory()->create();

    foreach ($pages as $path) {
        $this->actingAs($customer)->get($path)->assertOk();
    }

    // A customer sign-in gives no way into the admin panel.
    $this->actingAs($customer)->get('/admin/dashboard')->assertRedirect(route('admin.login'));
});
