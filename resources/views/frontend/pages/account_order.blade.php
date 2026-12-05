@extends('frontend.dashboard')

@section('frontend_contents')
<x-account-shell title="Order Details" :user="$user">
<div data-order data-json="{{ json_encode($order->toStorefront()) }}"></div>
<div class="no-print mt-6 flex flex-wrap gap-2"><a class="btn btn-line" href="{{ route('frontend.account.orders') }}">Back to orders</a></div>
</x-account-shell>
@endsection
