@extends('frontend.dashboard')

@section('frontend_contents')
<x-account-shell title="Dashboard" :user="$user">
<a href="{{ route('frontend.account.profile') }}" class="card mb-4 flex items-center gap-4 p-4 transition hover:border-brand-500"><x-account-avatar :user="$user" /><span class="min-w-0"><strong class="block truncate text-ink">{{ $user->name }}</strong><span class="text-sm">Manage profile and photo</span></span></a>
<div class="grid grid-cols-2 gap-3"><a class="card corner p-5 pt-6" href="{{ route('frontend.account.addresses') }}"><strong class="font-display text-3xl text-ink">{{ $addressCount }}</strong><span class="block text-sm">Saved addresses</span></a><a class="card corner p-5 pt-6" href="{{ route('frontend.wishlist') }}"><strong class="font-display text-3xl text-ink" data-count-text="wishlist">0</strong><span class="block text-sm">Wishlist (this browser)</span></a></div>
<h2 class="mt-8 mb-3 text-xl">Recent orders</h2>
<div class="card p-8 text-center"><p>Your online order history will appear here once checkout goes live.</p><div class="mt-4 flex flex-wrap justify-center gap-2"><a class="btn btn-primary btn-sm" href="{{ route('frontend.categories') }}">Browse products</a><a class="btn btn-line btn-sm" href="{{ route('frontend.track_order') }}">Track an order</a></div></div>
</x-account-shell>
@endsection
