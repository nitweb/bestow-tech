<?php

use App\Models\Admin;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\Admin\RolePermissionSeeder;

/*
 * These tests behave like one real browser: they sign in through the forms and carry the session
 * cookies from request to request, instead of using actingAs().
 */
beforeEach(function () {
    $this->withoutVite();
    $this->seed(RolePermissionSeeder::class);
    config(['session.driver' => 'file']);
    app()->forgetInstance('session.store');

    $this->jar = [];
    $this->customer = User::factory()->create();
    $this->admin = Admin::create(['name' => 'Boss', 'email' => 'boss@example.test', 'password' => 'a-long-test-password', 'role_id' => Role::where('slug', 'super-admin')->value('id')]);
});

function browse(string $method, string $url, array $data = [], array $headers = [])
{
    // Forget what the previous request left in memory, as a new PHP request would.
    app('auth')->forgetGuards();
    config(['auth.defaults.guard' => 'web']);
    app('session')->driver()->flush();

    $test = test();
    $response = $test->withCookies($test->jar)->{$method}($url, $data, ...($method === 'get' ? [] : [$headers]));

    $jar = $test->jar;
    foreach ($response->headers->getCookies() as $cookie) {
        if (str_contains($cookie->getName(), 'session')) {
            $jar[$cookie->getName()] = $response->getCookie($cookie->getName())->getValue();
        }
    }
    $test->jar = $jar;

    return $response;
}

function signInBoth(): void
{
    browse('post', '/admin/login', ['email' => 'boss@example.test', 'password' => 'a-long-test-password'])->assertRedirect();
    browse('post', '/login', ['email' => test()->customer->email, 'password' => 'password'])->assertRedirect();
    browse('get', '/admin/dashboard')->assertOk();
    browse('get', '/account')->assertOk();
}

it('keeps both accounts signed in, each with its own session cookie', function () {
    signInBoth();

    expect($this->jar)->toHaveCount(2);
});

it('keeps the customer signed in when the admin logs out', function () {
    signInBoth();

    browse('post', '/admin/logout')->assertRedirect('/admin/login');

    browse('get', '/admin/dashboard')->assertRedirect(route('admin.login'));
    browse('get', '/account')->assertOk();
});

it('keeps the admin signed in when the customer logs out', function () {
    signInBoth();

    browse('post', '/logout')->assertRedirect('/');

    browse('get', '/account')->assertRedirect(route('login'));
    browse('get', '/admin/dashboard')->assertOk();
});

it('disables an open customer session without affecting the admin, and allows login after enabling', function () {
    signInBoth();
    $url = "/admin/customers/{$this->customer->id}/status";

    browse('patch', $url, ['is_active' => 0], ['Accept' => 'application/json'])->assertOk()->assertJson(['is_active' => false]);
    expect($this->customer->refresh()->is_active)->toBeFalse();

    browse('get', '/')->assertRedirect(route('login'));
    browse('get', '/account')->assertRedirect(route('login'));
    browse('get', '/admin/dashboard')->assertOk();
    browse('post', '/login', ['email' => $this->customer->email, 'password' => 'password'])
        ->assertSessionHasErrors(['email' => 'Your account has been disabled. Please contact us.']);
    browse('get', '/account')->assertRedirect(route('login'));

    browse('patch', $url, ['is_active' => 1], ['Accept' => 'application/json'])->assertOk();
    browse('post', '/login', ['email' => $this->customer->email, 'password' => 'password'])->assertSessionHasNoErrors();
    browse('get', '/account')->assertOk();
});

it('does not reveal a disabled account to someone with the wrong password', function () {
    $this->customer->forceFill(['is_active' => false])->save();

    browse('post', '/login', ['email' => $this->customer->email, 'password' => 'wrong'])
        ->assertSessionHasErrors(['email' => trans('auth.failed')]);
});

it('requires the wanted state when changing a customer status', function () {
    $this->actingAs($this->admin, 'admin')->patch("/admin/customers/{$this->customer->id}/status")->assertSessionHasErrors('is_active');
});

it('loads SweetAlert2 from a valid address', function (string $url) {
    $this->get($url)->assertSee('sweetalert2@11.14.5/dist', false)->assertDontSee('sweetalert2@@', false);
})->with(['/login', '/admin/login']);
