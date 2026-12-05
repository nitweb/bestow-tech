<?php

use App\Mail\OrderUpdate;
use App\Models\Admin;
use App\Models\Coupon;
use App\Models\District;
use App\Models\Order;
use App\Models\Product;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\Admin\RolePermissionSeeder;
use Database\Seeders\DemoCatalogSeeder;
use Database\Seeders\LocationSeeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

beforeEach(function () {
    $this->withoutVite();
    Mail::fake();
    $this->seed([RolePermissionSeeder::class, LocationSeeder::class, DemoCatalogSeeder::class]);
    $this->product = Product::published()->where('is_preorder', false)->orderBy('id')->first();
    $this->product->update(['price' => 20000, 'stock' => 5]);
});

function checkout(Product $product, array $overrides = []): array
{
    return $overrides + [
        'request_id' => Str::random(32), 'mode' => 'cart', 'name' => 'Rahim', 'phone' => '01712345678', 'email' => 'rahim@example.test',
        'district' => 'Dhaka', 'area' => District::where('name', 'Dhaka')->first()->areas()->value('name'),
        'address' => 'House 1, Road 2, Block C', 'payment' => 'Cash on delivery', 'terms' => 'on',
        'items' => [['id' => $product->id, 'qty' => 2]], 'total' => 40070,
    ];
}

function orderAdmin(string $role = 'order-manager'): Admin
{
    return Admin::create(['name' => 'Staff', 'email' => $role.'@example.test', 'password' => 'secret-password', 'role_id' => Role::where('slug', $role)->value('id')]);
}

it('places an order priced by the server and takes the stock', function () {
    $this->postJson('/orders', checkout($this->product))->assertCreated();

    $order = Order::with('items')->sole();
    expect($order->total)->toEqual(40070)->and($order->shipping)->toEqual(70)->and($order->items)->toHaveCount(1)
        ->and($this->product->fresh()->stock)->toBe(3);
    Mail::assertSent(OrderUpdate::class);
    (new OrderUpdate($order))->assertSeeInHtml($order->number)->assertSeeInHtml('40,070');
});

it('refuses a total that does not match the server', function () {
    $this->postJson('/orders', checkout($this->product, ['total' => 1]))->assertJsonValidationErrors('total');
    expect(Order::count())->toBe(0)->and($this->product->fresh()->stock)->toBe(5);
});

it('refuses more units than are in stock', function () {
    $this->postJson('/orders', checkout($this->product, ['items' => [['id' => $this->product->id, 'qty' => 6]]]))->assertJsonValidationErrors('items');
});

it('refuses an area outside the district', function () {
    $this->postJson('/orders', checkout($this->product, ['area' => 'Nowhere']))->assertJsonValidationErrors('area');
});

it('creates one order when the same checkout is sent twice', function () {
    $input = checkout($this->product);
    $this->postJson('/orders', $input)->assertCreated();
    $this->postJson('/orders', $input)->assertOk();

    expect(Order::count())->toBe(1)->and($this->product->fresh()->stock)->toBe(3);
});

it('applies and counts a coupon, and stops at its limit', function () {
    Coupon::where('code', 'WELCOME500')->update(['usage_limit' => 1]);
    $input = fn () => checkout($this->product, ['coupon' => 'WELCOME500', 'total' => 39570]);

    $this->postJson('/orders', $input())->assertCreated();
    expect(Coupon::where('code', 'WELCOME500')->value('used_count'))->toEqual(1);
    $this->postJson('/orders', $input())->assertJsonValidationErrors('coupon');
});

it('removes bought items from the saved cart', function () {
    $user = User::factory()->create();
    $this->actingAs($user)->putJson('/shop/lists', ['cart' => [['id' => $this->product->id, 'qty' => 2]]]);
    $this->postJson('/orders', checkout($this->product))->assertCreated();

    expect(DB::table('cart_items')->count())->toBe(0)->and($user->orders()->count())->toBe(1);
});

it('shows the confirmation only to the buyer', function () {
    $this->postJson('/orders', checkout($this->product));
    $number = Order::value('number');

    $this->get("/order-success/{$number}")->assertOk()->assertSee('rahim@example.test');
    $this->flushSession();
    $this->get("/order-success/{$number}")->assertOk()->assertDontSee('rahim@example.test');
});

it('tracks an order only with the matching contact', function () {
    $this->postJson('/orders', checkout($this->product));
    $number = Order::value('number');

    $this->postJson('/track-order/lookup', ['order' => $number, 'contact' => '+880 1712-345678'])->assertOk()->assertJsonPath('no', $number);
    $this->postJson('/track-order/lookup', ['order' => $number, 'contact' => 'other@example.test'])->assertNotFound();
});

it('keeps order history private to its customer', function () {
    $this->actingAs(User::factory()->create())->postJson('/orders', checkout($this->product));
    $number = Order::value('number');

    $this->get('/account/orders')->assertOk()->assertSee($number);
    $this->get('/account')->assertOk()->assertSee($number);
    $this->get("/account/orders/{$number}")->assertOk();
    $this->actingAs(User::factory()->create())->get("/account/orders/{$number}")->assertNotFound();
});

it('lets an order manager move, invoice and cancel an order', function () {
    $this->postJson('/orders', checkout($this->product));
    $order = Order::sole();
    $this->actingAs(orderAdmin(), 'admin');

    foreach (['/admin/dashboard', '/admin/orders', '/admin/orders?status=0&q=Rahim', "/admin/orders/{$order->number}", "/admin/orders/{$order->number}/invoice"] as $url) {
        $this->get($url)->assertOk()->assertSee($order->number);
    }

    $this->patch("/admin/orders/{$order->number}/status", ['stage' => 2])->assertSessionHas('success');
    expect($order->fresh()->statusLabel())->toBe('Packed');

    $this->patch("/admin/orders/{$order->number}/cancel")->assertSessionHas('success');
    expect($this->product->fresh()->stock)->toBe(5);

    $this->patch("/admin/orders/{$order->number}/cancel")->assertSessionHasErrors('order');
    expect($this->product->fresh()->stock)->toBe(5);
});

it('marks cash on delivery paid when delivered', function () {
    $this->postJson('/orders', checkout($this->product));
    $order = Order::sole();

    $this->actingAs(orderAdmin(), 'admin')->patch("/admin/orders/{$order->number}/status", ['stage' => 4]);
    expect($order->fresh()->payment_status)->toBe('paid');
});

it('keeps orders and coupons away from other staff', function () {
    $this->actingAs(orderAdmin('catalog-manager'), 'admin');

    $this->get('/admin/orders')->assertForbidden();
    $this->get('/admin/coupons')->assertForbidden();
});

it('lets marketing staff manage coupons', function () {
    $this->actingAs(orderAdmin('content-editor'), 'admin');

    $this->get('/admin/coupons')->assertOk()->assertSee('BESTOW5');
    $this->get('/admin/coupons/add')->assertOk();
    $this->post('/admin/coupons', ['code' => 'eid10', 'type' => 'percent', 'value' => 10, 'is_active' => '1'])->assertRedirect(route('admin.coupon.list'));
    $coupon = Coupon::where('code', 'EID10')->sole();
    $this->get("/admin/coupons/{$coupon->id}/edit")->assertOk();
    $this->post('/admin/coupons', ['code' => 'BIG', 'type' => 'percent', 'value' => 99])->assertSessionHasErrors('value');
    $this->delete("/admin/coupons/{$coupon->id}")->assertRedirect();
});
