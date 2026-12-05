@extends('admin.dashboard')

@section('admin_title', 'Orders')

@section('admin_contents')
<div class="mb-5"><h1 class="text-2xl">Orders</h1></div>
<form method="GET" class="mb-4 grid max-w-4xl gap-2 sm:grid-cols-[1fr_auto_auto_auto]">
<input class="field" type="search" name="q" value="{{ $search }}" placeholder="Order number, name, mobile or email" aria-label="Search orders">
<select class="field" name="status" aria-label="Order status"><option value="">All statuses</option>@foreach (\App\Models\Order::STAGES as $i => $label)<option value="{{ $i }}" @selected($status === (string) $i)>{{ $label }}</option>@endforeach<option value="cancelled" @selected($status === 'cancelled')>Cancelled</option></select>
<select class="field" name="payment" aria-label="Payment status"><option value="">All payments</option>@foreach (\App\Models\Order::PAYMENT_STATUSES as $key => $label)<option value="{{ $key }}" @selected($payment === $key)>{{ $label }}</option>@endforeach</select>
<button class="btn btn-line">Filter</button></form>
@include('admin.backend.orders.orders_table')
<div class="mt-4">{{ $orders->links() }}</div>
@endsection
