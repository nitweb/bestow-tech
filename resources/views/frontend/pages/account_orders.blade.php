@extends('frontend.dashboard')

@section('frontend_contents')
<x-account-shell title="Order History" :user="$user">
<x-order-list :orders="$orders" />
<div class="mt-4">{{ $orders->links() }}</div>
</x-account-shell>
@endsection
