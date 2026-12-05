@extends('admin.dashboard')

@section('admin_title', 'Customers')

@section('admin_contents')
<div class="mb-5"><h1 class="text-2xl">Customers</h1></div>
<form method="GET" class="mb-4 flex max-w-md gap-2"><input class="field" type="search" name="q" value="{{ $search }}" placeholder="Search name, email or mobile" aria-label="Search customers"><button class="btn btn-line">Search</button></form>
<div class="card overflow-x-auto"><table class="table"><thead><tr><th>Customer</th><th>Mobile</th><th>Joined</th><th>Status</th><th><span class="sr-only">Actions</span></th></tr></thead><tbody>
@forelse ($customers as $item)
<tr><td><strong class="text-ink">{{ $item->name }}</strong><br><span class="text-xs">{{ $item->email }}</span></td><td>{{ $item->phone }}</td><td>{{ $item->created_at->format('j M Y') }}</td><td><span class="badge">{{ $item->is_active ? 'Active' : 'Disabled' }}</span></td><td class="text-right"><a class="btn btn-line" href="{{ route('admin.customer.show', $item) }}">View</a></td></tr>
@empty
<tr><td colspan="5">No customers found.</td></tr>
@endforelse
</tbody></table></div><div class="mt-4">{{ $customers->links() }}</div>
@endsection
