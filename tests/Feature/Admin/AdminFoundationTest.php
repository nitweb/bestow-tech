<?php

use App\Models\Admin;
use App\Models\Area;
use App\Models\DeliveryZone;
use App\Models\District;
use App\Models\Role;
use Database\Seeders\Admin\RolePermissionSeeder;
use Database\Seeders\LocationSeeder;

beforeEach(function () {
    $this->withoutVite();
    $this->seed(RolePermissionSeeder::class);
});

function adminWithRole(string $role, array $attributes = []): Admin
{
    static $n = 0;
    $n++;

    return Admin::create($attributes + [
        'name' => "Admin {$n}",
        'email' => "admin{$n}@example.test",
        'password' => 'a-long-test-password',
        'role_id' => Role::where('slug', $role)->value('id'),
    ]);
}

it('sends guests to the admin login', function (string $url) {
    $this->get($url)->assertRedirect(route('admin.login'));
})->with(['/admin/dashboard', '/admin/admins', '/admin/roles', '/admin/delivery', '/admin/account']);

it('does not let a customer session open the admin panel', function () {
    $this->actingAs(App\Models\User::factory()->create())->get('/admin/dashboard')->assertRedirect(route('admin.login'));
});

it('logs an active admin in and rejects a disabled one', function () {
    $active = adminWithRole('super-admin');
    $disabled = adminWithRole('super-admin', ['is_active' => false]);

    $this->post('/admin/login', ['email' => $disabled->email, 'password' => 'a-long-test-password'])->assertSessionHasErrors('email');
    $this->assertGuest('admin');

    $this->post('/admin/login', ['email' => $active->email, 'password' => 'a-long-test-password'])->assertRedirect(route('admin.dashboard', absolute: false));
    $this->assertAuthenticatedAs($active, 'admin');
});

it('signs out an admin disabled during a session', function () {
    $this->actingAs(adminWithRole('super-admin', ['is_active' => false]), 'admin')->get('/admin/dashboard')->assertRedirect(route('admin.login'));
});

it('opens every admin screen for a super admin', function () {
    $this->seed(LocationSeeder::class);
    $admin = adminWithRole('super-admin');
    $role = Role::where('slug', 'order-manager')->first();

    foreach (['/admin/dashboard', '/admin/admins', '/admin/admins/add', "/admin/admins/{$admin->id}/edit", '/admin/roles', '/admin/roles/add', "/admin/roles/{$role->id}/edit", '/admin/delivery', '/admin/account'] as $url) {
        $this->actingAs($admin, 'admin')->get($url)->assertOk();
    }
});

it('keeps other roles out of admin management', function () {
    $this->actingAs(adminWithRole('order-manager'), 'admin');

    $this->get('/admin/dashboard')->assertOk();
    $this->get('/admin/admins')->assertForbidden();
    $this->get('/admin/roles')->assertForbidden();
    $this->get('/admin/delivery')->assertForbidden();
    $this->post('/admin/admins', [])->assertForbidden();
});

it('lets a super admin create an admin', function () {
    $this->actingAs(adminWithRole('super-admin'), 'admin')->post('/admin/admins', [
        'name' => 'New Person', 'email' => 'new@example.test', 'role_id' => Role::where('slug', 'content-editor')->value('id'),
        'password' => 'another-long-password', 'password_confirmation' => 'another-long-password', 'is_active' => '1',
    ])->assertRedirect(route('admin.admins.list'));

    expect(Admin::where('email', 'new@example.test')->first()->hasPermission('content.manage'))->toBeTrue();
});

it('stops a super admin removing their own access', function () {
    $admin = adminWithRole('super-admin');
    $this->actingAs($admin, 'admin');

    $this->delete("/admin/admins/{$admin->id}")->assertSessionHas('error');
    $this->patch("/admin/admins/{$admin->id}", ['name' => $admin->name, 'email' => $admin->email, 'role_id' => $admin->role_id])->assertSessionHas('error');

    expect($admin->fresh()->is_active)->toBeTrue();
});

it('protects the super admin role', function () {
    $role = Role::where('slug', 'super-admin')->first();

    $this->actingAs(adminWithRole('super-admin'), 'admin')->delete("/admin/roles/{$role->id}")->assertForbidden();
});

it('seeds locations once and keeps edited charges', function () {
    $this->seed(LocationSeeder::class);
    DeliveryZone::where('slug', 'inside')->update(['charge' => 80]);
    $this->seed(LocationSeeder::class);

    expect(District::count())->toBe(64)
        ->and(Area::count())->toBe(564)
        ->and(DeliveryZone::where('slug', 'inside')->value('charge'))->toBe(80)
        ->and(District::where('name', 'Gazipur')->first()->zone->charge)->toBe(100);
});
