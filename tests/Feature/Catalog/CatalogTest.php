<?php

use App\Models\Admin;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Role;
use Database\Seeders\Admin\RolePermissionSeeder;
use Database\Seeders\DemoCatalogSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    $this->withoutVite();
    $this->seed([RolePermissionSeeder::class, DemoCatalogSeeder::class]);
});

function catalogAdmin(string $role = 'catalog-manager'): Admin
{
    return Admin::create(['name' => 'Catalog', 'email' => "{$role}@example.test", 'password' => 'a-long-test-password', 'role_id' => Role::where('slug', $role)->value('id')]);
}

function productInput(array $overrides = []): array
{
    return $overrides + [
        'name' => 'Test Mouse 900', 'category_id' => Category::whereNotNull('parent_id')->where('slug', 'mouse')->value('id'),
        'brand_id' => Brand::value('id'), 'price' => 1500, 'stock' => 4, 'sku' => 'TEST-900',
        'specs' => "Connection: Wireless\nDPI: 1600", 'is_active' => '1',
    ];
}

it('seeds the demo catalog once', function () {
    $this->seed(DemoCatalogSeeder::class);

    expect(Product::count())->toBe(128)->and(Brand::count())->toBe(52)->and(Category::whereNull('parent_id')->count())->toBe(10);
});

it('publishes products from the database', function () {
    $this->getJson('/catalog.json')->assertOk()->assertJsonCount(128, 'products');
    $this->get('/category/laptop')->assertOk()->assertSee('data-pid', false)->assertSee('/product/', false);
});

it('lets a catalog manager create a product that appears on the website', function () {
    Storage::fake('public');
    $this->getJson('/catalog.json');

    $this->actingAs(catalogAdmin(), 'admin')
        ->post('/admin/products', productInput(['images' => [UploadedFile::fake()->image('mouse.jpg')]]))
        ->assertSessionHasNoErrors()->assertRedirect(route('admin.product.list'));

    $product = Product::where('sku', 'TEST-900')->firstOrFail();
    expect($product->specs())->toBe(['Connection' => 'Wireless', 'DPI' => '1600'])->and($product->images)->toHaveCount(1);

    $this->get('/product/test-mouse-900')->assertOk()->assertSee('Test Mouse 900')->assertSee('Wireless');
    $this->getJson('/catalog.json')->assertJsonCount(129, 'products');
});

it('hides disabled and deleted products', function () {
    $product = Product::firstOrFail();
    $product->update(['is_active' => false]);
    $this->get("/product/{$product->slug}")->assertNotFound();

    $product->update(['is_active' => true]);
    $product->delete();
    $this->get("/product/{$product->slug}")->assertNotFound();
});

it('validates product input', function () {
    $this->actingAs(catalogAdmin(), 'admin')
        ->post('/admin/products', productInput(['price' => 100, 'old_price' => 50, 'specs' => 'no colon here', 'images' => [UploadedFile::fake()->create('x.svg', 5, 'image/svg+xml')]]))
        ->assertSessionHasErrors(['old_price', 'images.0']);
});

it('keeps markup out of the catalog feed', function () {
    Product::firstOrFail()->update(['name' => '<img src=x onerror=alert(1)> "quoted"']);

    expect($this->getJson('/catalog.json')->json('products.0.name'))->not->toContain('<')->not->toContain('"');
});

it('opens the catalog admin screens', function () {
    $this->actingAs(catalogAdmin(), 'admin');
    $product = Product::value('id');
    $category = Category::value('id');
    $brand = Brand::value('id');

    foreach (['/admin/products', '/admin/products/add', "/admin/products/{$product}/edit", '/admin/categories', '/admin/categories/add', "/admin/categories/{$category}/edit", '/admin/brands', '/admin/brands/add', "/admin/brands/{$brand}/edit"] as $url) {
        $this->get($url)->assertOk();
    }
});

it('refuses roles without catalog permission', function () {
    $this->actingAs(catalogAdmin('order-manager'), 'admin')->get('/admin/products')->assertForbidden();
});

it('protects categories and brands that are in use', function () {
    $this->actingAs(catalogAdmin(), 'admin');
    $product = Product::firstOrFail();

    $this->delete("/admin/brands/{$product->brand_id}")->assertSessionHas('error');
    $this->delete("/admin/categories/{$product->category_id}")->assertSessionHas('error');
});

it('previews an import without writing', function () {
    $this->artisan('catalog:import', ['file' => database_path('data/catalog.json'), '--source' => 'sample'])
        ->expectsOutputToContain('Preview only')->assertSuccessful();

    expect(Product::count())->toBe(128);
});
