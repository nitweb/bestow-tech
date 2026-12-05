<?php

/*
 * Admin permissions by module, and the starting roles. Run `php artisan db:seed` after editing.
 * Managing admins and roles is reserved for Super Admin and is deliberately not listed here.
 */
return [

    'modules' => [
        'Catalog' => ['products.manage' => 'Manage products', 'categories.manage' => 'Manage categories', 'brands.manage' => 'Manage brands'],
        'Sales' => ['orders.manage' => 'Manage orders and payments', 'customers.view' => 'View customers', 'customers.manage' => 'Enable and disable customers', 'marketing.manage' => 'Manage coupons and campaigns', 'enquiries.manage' => 'Manage messages and subscribers'],
        'Content' => ['content.manage' => 'Manage pages and banners', 'builder.manage' => 'Manage PC Builder'],
        'System' => ['settings.manage' => 'Manage settings and delivery charges'],
    ],

    'roles' => [
        'catalog-manager' => ['name' => 'Catalog Manager', 'permissions' => ['products.manage', 'categories.manage', 'brands.manage', 'builder.manage']],
        'order-manager' => ['name' => 'Order Manager', 'permissions' => ['orders.manage', 'customers.view', 'enquiries.manage']],
        'content-editor' => ['name' => 'Content Editor', 'permissions' => ['content.manage', 'marketing.manage']],
    ],

];
