@extends('admin.dashboard')

@section('admin_title', 'Customer')

@section('admin_contents')
<div class="mb-5 flex flex-wrap items-center justify-between gap-3"><h1 class="text-2xl">{{ $customer->name }}</h1><a class="btn btn-line" href="{{ route('admin.customer.list') }}">Back</a></div>
<div class="card grid max-w-2xl gap-2 p-5"><p><strong>Email:</strong> {{ $customer->email }}</p><p><strong>Mobile:</strong> {{ $customer->phone ?? 'Not added' }}</p><p><strong>Joined:</strong> {{ $customer->created_at->format('j M Y') }}</p><p><strong>Last sign-in:</strong> {{ $customer->last_login_at?->format('j M Y, g:i A') ?? 'Never' }}</p><p><strong>Status:</strong> <span data-status class="badge {{ $customer->is_active ? 'bg-emerald-50 text-emerald-800' : 'bg-red-50 text-red-800' }}">{{ $customer->is_active ? 'Active' : 'Disabled' }}</span></p>
@if (auth('admin')->user()->hasPermission('customers.manage'))<form method="POST" action="{{ route('admin.customer.status', $customer) }}" data-status-form>@csrf @method('PATCH')<input type="hidden" name="is_active" value="{{ $customer->is_active ? 0 : 1 }}"><button class="btn {{ $customer->is_active ? 'btn-danger' : 'btn-primary' }}">{{ $customer->is_active ? 'Disable account' : 'Enable account' }}</button></form>@endif</div>
@if (auth('admin')->user()->hasPermission('orders.manage'))
<h2 class="mt-6 mb-3 text-lg">Orders</h2>@include('admin.backend.orders.orders_table', ['orders' => $customer->orders()->take(20)->get()])
@endif
<h2 class="mt-6 mb-3 text-lg">Addresses</h2><div class="grid max-w-2xl gap-3">
@forelse ($customer->addresses as $address)
<div class="card p-4"><span class="badge">{{ $address->label }}</span><p class="mt-2">{{ $address->name }} · {{ $address->phone }}<br>{{ $address->line() }}</p></div>
@empty
<p>No saved addresses.</p>
@endforelse
</div>
@endsection
