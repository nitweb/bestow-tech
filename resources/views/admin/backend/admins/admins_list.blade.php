@extends('admin.dashboard')

@section('admin_title', 'Admin accounts')

@section('admin_contents')
<div class="mb-5 flex flex-wrap items-center justify-between gap-3"><h1 class="text-2xl">Admin accounts</h1><a class="btn btn-primary" href="{{ route('admin.admins.add') }}">Add admin</a></div>
<div class="card overflow-x-auto"><table class="table">
<thead><tr><th>Name</th><th>Role</th><th>Status</th><th>Last login</th><th><span class="sr-only">Actions</span></th></tr></thead>
<tbody>
@foreach ($admins as $item)
<tr><td><strong class="text-ink">{{ $item->name }}</strong><br>{{ $item->email }}</td><td>{{ $item->role?->name ?? 'None' }}</td><td><span class="badge">{{ $item->is_active ? 'Active' : 'Disabled' }}</span></td><td>{{ $item->last_login_at?->timezone('Asia/Dhaka')->format('d M Y, g:i a') ?? 'Never' }}</td>
<td><div class="flex justify-end gap-2"><a class="btn btn-line" href="{{ route('admin.admins.edit', $item) }}">Edit</a>
@unless ($item->is(auth('admin')->user()))
<form method="POST" action="{{ route('admin.admins.delete', $item) }}" data-confirm="Delete {{ $item->name }}?">@csrf @method('DELETE')<button class="btn btn-danger">Delete</button></form>
@endunless
</div></td></tr>
@endforeach
</tbody></table></div>
<div class="mt-4">{{ $admins->links() }}</div>
@endsection
