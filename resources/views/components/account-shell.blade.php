@props(['title', 'user'])
<div class="wrap pt-6"><p class="eyebrow">My account</p><h1 class="text-3xl">{{ $title }}</h1><p class="text-sm">Signed in as <strong class="text-ink">{{ $user->name }}</strong></p>
<div class="mt-6 grid items-start gap-6 lg:grid-cols-[240px_1fr]"><nav class="card flex min-w-0 gap-1 overflow-x-auto p-2 lg:grid" aria-label="Account">
<a class="side-link shrink-0" href="{{ route('frontend.account.dashboard') }}" @if (request()->routeIs('frontend.account.dashboard')) aria-current="page" @endif><svg class="icon" aria-hidden="true"><use href="#i-home"/></svg>Dashboard</a>
<a class="side-link shrink-0" href="{{ route('frontend.account.orders') }}" @if (request()->routeIs('frontend.account.orders*')) aria-current="page" @endif><svg class="icon" aria-hidden="true"><use href="#i-package"/></svg>Orders</a>
<a class="side-link shrink-0" href="{{ route('frontend.account.profile') }}" @if (request()->routeIs('frontend.account.profile*')) aria-current="page" @endif><svg class="icon" aria-hidden="true"><use href="#i-user"/></svg>Profile</a>
<a class="side-link shrink-0" href="{{ route('frontend.account.addresses') }}" @if (request()->routeIs('frontend.account.addresses*')) aria-current="page" @endif><svg class="icon" aria-hidden="true"><use href="#i-pin"/></svg>Addresses</a>
<a class="side-link shrink-0" href="{{ route('frontend.account.settings') }}" @if (request()->routeIs('frontend.account.settings*')) aria-current="page" @endif><svg class="icon" aria-hidden="true"><use href="#i-settings"/></svg>Settings</a>
<a class="side-link shrink-0" href="{{ route('frontend.wishlist') }}" @if (request()->routeIs('frontend.wishlist')) aria-current="page" @endif><svg class="icon" aria-hidden="true"><use href="#i-heart"/></svg>Wishlist</a>
<a class="side-link shrink-0" href="{{ route('frontend.compare') }}" @if (request()->routeIs('frontend.compare')) aria-current="page" @endif><svg class="icon" aria-hidden="true"><use href="#i-compare"/></svg>Compare</a>
<a class="side-link shrink-0" href="{{ route('frontend.track_order') }}" @if (request()->routeIs('frontend.track_order')) aria-current="page" @endif><svg class="icon" aria-hidden="true"><use href="#i-truck"/></svg>Track order</a>
<form method="POST" action="{{ route('logout') }}" data-confirm="Log out?" data-confirm-text="You can sign back in at any time." data-confirm-button="Log out">@csrf<button class="side-link w-full shrink-0"><svg class="icon" aria-hidden="true"><use href="#i-logout"/></svg>Log out</button></form>
</nav><div class="min-w-0">{{ $slot }}</div></div></div>
