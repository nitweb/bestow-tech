@php($me = auth('admin')->user())
<aside data-sidebar id="sidebar" class="border-line bg-white p-4 max-lg:hidden max-lg:border-b lg:border-r">
    <a href="{{ route('admin.dashboard') }}" class="mb-6 block px-2"><img src="/assets/frontend/images/logo/wordmark.svg" width="170" height="40" alt="Bestow Tech"></a>
    <nav aria-label="Admin" class="grid gap-1">
        <a class="side-link" href="{{ route('admin.dashboard') }}" @if(request()->routeIs('admin.dashboard')) aria-current="page" @endif>Dashboard</a>
        @foreach (['order' => ['orders.manage', 'Orders'], 'enquiry' => ['enquiries.manage', 'Messages'], 'coupon' => ['marketing.manage', 'Coupons'], 'banner' => ['content.manage', 'Banners'], 'page' => ['content.manage', 'Pages'], 'product' => ['products.manage', 'Products'], 'category' => ['categories.manage', 'Categories'], 'brand' => ['brands.manage', 'Brands'], 'customer' => ['customers.view', 'Customers']] as $module => [$permission, $label])
            @if ($me->hasPermission($permission))
                <a class="side-link" href="{{ route("admin.{$module}.list") }}" @if(request()->routeIs("admin.{$module}.*")) aria-current="page" @endif>{{ $label }}</a>
            @endif
        @endforeach
        @if ($me->hasPermission('settings.manage'))
            <a class="side-link" href="{{ route('admin.setting.edit') }}" @if(request()->routeIs('admin.setting.*')) aria-current="page" @endif>Site settings</a>
            <a class="side-link" href="{{ route('admin.delivery.list') }}" @if(request()->routeIs('admin.delivery.*')) aria-current="page" @endif>Delivery charges</a>
        @endif
        @if ($me->isSuperAdmin())
            <a class="side-link" href="{{ route('admin.admins.list') }}" @if(request()->routeIs('admin.admins.*')) aria-current="page" @endif>Admin accounts</a>
            <a class="side-link" href="{{ route('admin.roles.list') }}" @if(request()->routeIs('admin.roles.*')) aria-current="page" @endif>Roles</a>
        @endif
        <a class="side-link" href="{{ route('admin.account.edit') }}" @if(request()->routeIs('admin.account.*')) aria-current="page" @endif>My account</a>
        <a class="side-link" href="{{ route('frontend.home') }}" target="_blank" rel="noopener">View website</a>
    </nav>
</aside>
