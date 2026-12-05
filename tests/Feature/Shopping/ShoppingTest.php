<?php

use App\Models\DeliveryZone;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DemoCatalogSeeder;
use Database\Seeders\LocationSeeder;
use Illuminate\Support\Facades\DB;

beforeEach(function () {
    $this->withoutVite();
    $this->seed([LocationSeeder::class, DemoCatalogSeeder::class]);
    [$this->first, $this->second] = Product::published()->where('is_preorder', false)->where('stock', '>', 2)->orderBy('id')->take(2)->get()->all();
});

it('prices a cart on the server and ignores prices sent by the browser', function () {
    $this->postJson('/cart/quote', ['items' => [['id' => $this->first->id, 'qty' => 2, 'price' => 1]], 'district' => 'Dhaka'])
        ->assertOk()
        ->assertJsonPath('subtotal', $this->first->price * 2)
        ->assertJsonPath('shipping', 70)
        ->assertJsonPath('total', $this->first->price * 2 + 70);
});

it('limits quantities to stock and drops hidden products', function () {
    $this->second->update(['is_active' => false]);

    $this->postJson('/cart/quote', ['items' => [['id' => $this->first->id, 'qty' => 999], ['id' => $this->second->id, 'qty' => 1]]])
        ->assertJsonCount(1, 'lines')
        ->assertJsonPath('lines.0.qty', $this->first->stock);
});

it('uses the delivery charge edited in the admin panel', function () {
    DeliveryZone::where('slug', 'inside')->update(['charge' => 95]);

    $this->postJson('/cart/quote', ['items' => [['id' => $this->first->id, 'qty' => 1]], 'district' => 'Dhaka'])->assertJsonPath('shipping', 95);
});

it('applies a coupon only above its minimum spend', function () {
    $this->first->update(['price' => 20000, 'stock' => 5]);
    $items = ['items' => [['id' => $this->first->id, 'qty' => 1]], 'coupon' => 'welcome500'];

    $this->postJson('/cart/quote', $items)->assertJsonPath('discount', 500)->assertJsonPath('code', 'WELCOME500');

    $this->first->update(['price' => 100]);
    $this->postJson('/cart/quote', $items)->assertJsonPath('discount', 0)->assertJsonPath('pending', 'WELCOME500');
});

it('does not let guests save lists', function () {
    $this->putJson('/shop/lists', ['cart' => []])->assertUnauthorized();
});

it('saves each customer their own lists', function () {
    $owner = User::factory()->create();

    $this->actingAs($owner)->putJson('/shop/lists', [
        'cart' => [['id' => $this->first->id, 'qty' => 2], ['id' => 999999, 'qty' => 1]],
        'wishlist' => [$this->second->id, $this->second->id],
    ])->assertOk()->assertJson(['cart' => [['id' => $this->first->id, 'qty' => 2]], 'wishlist' => [$this->second->id]]);

    // A list that is not sent is left alone.
    $this->putJson('/shop/lists', ['compare' => [$this->first->id]])->assertJsonCount(1, 'cart');

    $this->actingAs(User::factory()->create())->putJson('/shop/lists', ['cart' => []]);
    expect(DB::table('cart_items')->where('user_id', $owner->id)->count())->toBe(1);
});

it('merges a guest cart into the account at sign-in', function () {
    $this->actingAs(User::factory()->create());
    $this->putJson('/shop/lists', ['cart' => [['id' => $this->first->id, 'qty' => 2]]]);

    $this->postJson('/shop/lists/merge', ['cart' => [['id' => $this->first->id, 'qty' => 1], ['id' => $this->second->id, 'qty' => 1]], 'compare' => [], 'wishlist' => []])
        ->assertJson(['cart' => [['id' => $this->first->id, 'qty' => 2], ['id' => $this->second->id, 'qty' => 1]]]);
});

it('allows at most four products in a comparison', function () {
    $ids = Product::published()->take(5)->pluck('id')->all();

    $this->actingAs(User::factory()->create())->putJson('/shop/lists', ['compare' => $ids])->assertJsonValidationErrors('compare');
});

it('refuses a disabled customer', function () {
    $user = User::factory()->create();
    $user->forceFill(['is_active' => false])->save();

    $this->actingAs($user)->putJson('/shop/lists', ['cart' => []])->assertForbidden();
});

it('hands the saved lists to the storefront page', function () {
    $this->actingAs(User::factory()->create())->putJson('/shop/lists', ['wishlist' => [$this->first->id]]);

    $this->get('/wishlist')->assertOk()->assertSee('&quot;wishlist&quot;:['.$this->first->id.']', false);
});
