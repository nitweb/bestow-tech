@extends('admin.dashboard')

@section('admin_title', 'Customer')

@section('admin_contents')
<div class="mb-5 flex flex-wrap items-center justify-between gap-3"><h1 class="text-2xl">{{ $customer->name }}</h1><a class="btn btn-line" href="{{ route('admin.customer.list') }}">Back</a></div>
<div class="card grid max-w-2xl gap-2 p-5"><p><strong>Email:</strong> {{ $customer->email }}</p><p><strong>Mobile:</strong> {{ $customer->phone ?? 'Not added' }}</p><p><strong>Joined:</strong> {{ $customer->created_at->format('j M Y') }}</p><p><strong>Last sign-in:</strong> {{ $customer->last_login_at?->format('j M Y, g:i A') ?? 'Never' }}</p><p><strong>Status:</strong> {{ $customer->is_active ? 'Active' : 'Disabled' }}</p>
@if (auth('admin')->user()->hasPermission('customers.manage'))<form method="POST" action="{{ route('admin.customer.status', $customer) }}" data-confirm="{{ $customer->is_active ? 'Disable' : 'Enable' }} this account?" data-confirm-text="{{ $customer->is_active ? 'The customer will be signed out and cannot log in.' : 'The customer will be able to log in again.' }}" data-confirm-button="{{ $customer->is_active ? 'Disable' : 'Enable' }}">@csrf @method('PATCH')<button class="btn {{ $customer->is_active ? 'btn-danger' : 'btn-primary' }}">{{ $customer->is_active ? 'Disable account' : 'Enable account' }}</button></form>@endif</div>
<h2 class="mt-6 mb-3 text-lg">Addresses</h2><div class="grid max-w-2xl gap-3">
@forelse ($customer->addresses as $address)
<div class="card p-4"><span class="badge">{{ $address->label }}</span><p class="mt-2">{{ $address->name }} · {{ $address->phone }}<br>{{ $address->line() }}</p></div>
@empty
<p>No saved addresses.</p>
@endforelse
</div>
@endsection
