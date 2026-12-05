<?php

use App\Models\Address;
use App\Models\Admin;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\Admin\RolePermissionSeeder;
use Database\Seeders\LocationSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    $this->withoutVite();
    $this->seed([RolePermissionSeeder::class, LocationSeeder::class]);
});

function addressInput(array $overrides = []): array
{
    return $overrides + ['label' => 'Home', 'name' => 'Rahim', 'phone' => '+880 1712-345678', 'district' => 'Dhaka', 'area' => App\Models\District::where('name', 'Dhaka')->first()->areas()->value('name'), 'address' => 'House 1, Road 2, Block C'];
}

it('sends guests to the login page', function (string $url) {
    $this->get($url)->assertRedirect(route('login'));
})->with(['/account', '/account/profile', '/account/profile/edit', '/account/addresses', '/account/orders', '/account/settings']);

it('shows every account page to a signed-in customer', function () {
    $this->actingAs(User::factory()->create(['name' => 'Karim Uddin']));

    foreach (['/account', '/account/profile', '/account/profile/edit', '/account/addresses', '/account/orders', '/account/settings'] as $url) {
        $this->get($url)->assertOk()->assertSee('Karim Uddin');
    }

    $this->get('/account/orders/BT123')->assertRedirect(route('frontend.track_order', ['order' => 'BT123']));
});

it('requires a valid mobile number and the terms to register', function () {
    $this->post('/register', ['name' => 'A', 'email' => 'a@example.test', 'phone' => '12345', 'password' => 'secret-pass-123', 'password_confirmation' => 'secret-pass-123'])
        ->assertSessionHasErrors(['phone', 'terms']);
    $this->assertGuest();
});

it('does not sign in a disabled customer and ends an open session', function () {
    $user = User::factory()->create();
    $user->forceFill(['is_active' => false])->save();

    $this->post('/login', ['email' => $user->email, 'password' => 'password']);
    $this->assertGuest();

    $this->actingAs($user)->get('/account')->assertRedirect(route('login'));
    $this->assertGuest();
});

it('answers password reset requests the same way for unknown emails', function () {
    $this->post('/forgot-password', ['email' => 'nobody@example.test'])->assertSessionHasNoErrors()->assertSessionHas('success');
});

it('updates the profile and asks for the password to change the email', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $this->patch('/account/profile', ['name' => 'New', 'email' => 'new@example.test', 'phone' => '01812345678'])->assertSessionHasErrors('current_password');
    $this->patch('/account/profile', ['name' => 'New', 'email' => 'new@example.test', 'phone' => '01812345678', 'current_password' => 'password'])->assertSessionHasNoErrors();

    expect($user->refresh()->email)->toBe('new@example.test')->and($user->phone)->toBe('01812345678');
});

it('manages addresses and keeps one default', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $this->post('/account/addresses', addressInput())->assertSessionHasNoErrors();
    $this->post('/account/addresses', addressInput(['label' => 'Office']))->assertSessionHasNoErrors();
    [$first, $second] = $user->addresses()->get()->all();
    expect($first->is_default)->toBeTrue()->and($first->phone)->toBe('01712345678');

    $this->patch("/account/addresses/{$second->id}/default");
    $this->get("/account/addresses?edit={$second->id}")->assertOk()->assertSee('Edit address');
    $this->delete("/account/addresses/{$second->id}");

    expect($first->refresh()->is_default)->toBeTrue()->and(Address::count())->toBe(1);
});

it('rejects an area outside the district', function () {
    $this->actingAs(User::factory()->create())->post('/account/addresses', addressInput(['area' => 'Nowhere']))->assertSessionHasErrors('area');
});

it('hides other customers addresses', function () {
    $owner = User::factory()->create();
    $this->actingAs($owner)->post('/account/addresses', addressInput());
    $id = Address::value('id');

    $this->actingAs(User::factory()->create());
    $this->patch("/account/addresses/{$id}", addressInput())->assertNotFound();
    $this->delete("/account/addresses/{$id}")->assertNotFound();
});

it('stores a profile photo and refuses other files', function () {
    Storage::fake('public');
    $user = User::factory()->create();
    $this->actingAs($user);

    $this->post('/account/avatar', ['avatar' => UploadedFile::fake()->create('x.svg', 5, 'image/svg+xml')])->assertSessionHasErrors('avatar');
    $this->post('/account/avatar', ['avatar' => UploadedFile::fake()->image('me.jpg')])->assertSessionHasNoErrors();

    Storage::disk('public')->assertExists($user->refresh()->avatar);
});

it('deletes an account only with the correct password', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $this->delete('/account', ['password' => 'wrong'])->assertSessionHasErrorsIn('userDeletion', 'password');
    $this->delete('/account', ['password' => 'password'])->assertRedirect('/');

    expect($user->fresh())->toBeNull();
});

it('shows the password reset screen in the storefront design', function () {
    $this->get('/reset-password/abc?email=a@example.test')->assertOk()->assertSee('Set a new password');
});

it('lets permitted admins view and disable customers', function () {
    $customer = User::factory()->create();
    $make = fn (string $role) => Admin::create(['name' => $role, 'email' => "{$role}@example.test", 'password' => 'a-long-test-password', 'role_id' => Role::where('slug', $role)->value('id')]);

    $this->actingAs($make('order-manager'), 'admin');
    $this->get('/admin/customers')->assertOk()->assertSee($customer->email);
    $this->get("/admin/customers/{$customer->id}")->assertOk();
    $this->patch("/admin/customers/{$customer->id}/status", ['is_active' => 0])->assertForbidden();

    $this->actingAs($make('super-admin'), 'admin')->patch("/admin/customers/{$customer->id}/status", ['is_active' => 0]);
    expect($customer->refresh()->is_active)->toBeFalse();
});
