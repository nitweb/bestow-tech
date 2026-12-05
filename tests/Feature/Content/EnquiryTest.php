<?php

use App\Models\Admin;
use App\Models\Enquiry;
use App\Models\Page;
use App\Models\Role;
use App\Support\Site;
use Database\Seeders\Admin\RolePermissionSeeder;
use Database\Seeders\DemoCatalogSeeder;

beforeEach(function () {
    $this->withoutVite();
    $this->seed([RolePermissionSeeder::class, DemoCatalogSeeder::class]);
});

function inboxAdmin(string $role): Admin
{
    return Admin::create(['name' => 'Staff', 'email' => $role.'@example.test', 'password' => 'secret-password', 'role_id' => Role::where('slug', $role)->value('id')]);
}

it('saves a contact message', function () {
    $this->postJson('/enquiries/contact', ['name' => 'Rahim', 'phone' => '+880 1712-345678', 'email' => 'rahim@example.test', 'subject' => 'Stock', 'message' => 'Is this laptop in stock?'])->assertOk();

    expect(Enquiry::sole())->type->toBe('contact')->phone->toBe('01712345678')->subject->toBe('Stock');
});

it('saves a service request', function () {
    $this->postJson('/enquiries/complaint', ['type' => 'Repair enquiry', 'order' => 'BT123', 'name' => 'Karim', 'phone' => '01812345678', 'product' => 'Monitor', 'message' => 'The screen flickers.'])->assertOk();

    expect(Enquiry::sole())->type->toBe('complaint')->subject->toBe('Repair enquiry')->order_ref->toBe('BT123');
});

it('subscribes an email once', function () {
    $this->postJson('/enquiries/newsletter', ['email' => 'News@example.test'])->assertOk();
    $this->postJson('/enquiries/newsletter', ['email' => 'news@example.test'])->assertOk();

    expect(Enquiry::count())->toBe(1);
});

it('rejects incomplete messages and unknown forms', function () {
    $this->postJson('/enquiries/contact', ['name' => 'X', 'phone' => '123', 'message' => 'short'])->assertUnprocessable();
    $this->postJson('/enquiries/other', [])->assertNotFound();

    expect(Enquiry::count())->toBe(0);
});

it('lets permitted staff handle messages and keeps others out', function () {
    $enquiry = Enquiry::create(['type' => 'contact', 'name' => '<b>Eve</b>', 'message' => '<script>alert(1)</script>']);

    $this->actingAs(inboxAdmin('content-editor'), 'admin')->get('/admin/messages')->assertForbidden();

    $this->actingAs(inboxAdmin('order-manager'), 'admin');
    $this->get('/admin/messages')->assertOk();
    $this->get('/admin/messages/'.$enquiry->id)->assertOk()->assertDontSee('<script>alert(1)', false);
    $this->patch('/admin/messages/'.$enquiry->id)->assertRedirect();

    expect($enquiry->fresh()->handled_at)->not->toBeNull();
});

it('uses the saved contact details on the contact pages', function (string $url) {
    Site::save(['phone_primary' => '01800000000', 'branch1_address' => 'New Road 5, Dhaka']);

    $this->get($url)->assertOk()->assertSee('01800000000')->assertDontSee('01309000146');
})->with(['/', '/contact-us', '/stores', '/service-center', '/emi-information', '/about-us']);

it('lets the About and EMI pages be rewritten', function (string $slug) {
    Page::where('slug', $slug)->update(['body' => "## Rewritten heading\n\nNew words."]);

    $this->get('/'.$slug)->assertOk()->assertSee('Rewritten heading');
})->with(['about-us', 'emi-information']);
