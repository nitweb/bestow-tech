@extends('admin.dashboard')

@section('admin_title', 'Roles')

@section('admin_contents')
<div class="mb-5 flex flex-wrap items-center justify-between gap-3"><h1 class="text-2xl">Roles</h1><a class="btn btn-primary" href="{{ route('admin.roles.add') }}">Add role</a></div>
<div class="card overflow-x-auto"><table class="table">
<thead><tr><th>Role</th><th>Permissions</th><th>Admins</th><th><span class="sr-only">Actions</span></th></tr></thead>
<tbody>
@foreach ($roles as $role)
<tr><td><strong class="text-ink">{{ $role->name }}</strong><br>{{ $role->description }}</td><td>{{ $role->is_super ? 'All' : $role->permissions_count }}</td><td>{{ $role->admins_count }}</td>
<td><div class="flex justify-end gap-2">
@unless ($role->is_super)
<a class="btn btn-line" href="{{ route('admin.roles.edit', $role) }}">Edit</a>
<form method="POST" action="{{ route('admin.roles.delete', $role) }}" data-confirm="Delete the {{ $role->name }} role?">@csrf @method('DELETE')<button class="btn btn-danger">Delete</button></form>
@endunless
</div></td></tr>
@endforeach
</tbody></table></div>
@endsection
