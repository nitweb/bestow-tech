@extends('frontend.dashboard')

@section('frontend_contents')
<x-account-shell title="Order History" :user="$user">
<div class="card p-8 text-center"><p>Your online order history will appear here once checkout goes live.</p><div class="mt-4 flex flex-wrap justify-center gap-2"><a class="btn btn-primary btn-sm" href="{{ route('frontend.categories') }}">Browse products</a><a class="btn btn-line btn-sm" href="{{ route('frontend.track_order') }}">Track an order</a></div></div>
</x-account-shell>
@endsection
