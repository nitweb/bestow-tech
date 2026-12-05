@extends('admin.dashboard')

@section('admin_title', 'Edit admin')

@section('admin_contents')
<div class="mb-5 flex flex-wrap items-center justify-between gap-3"><h1 class="text-2xl">Edit admin</h1></div>
<form method="POST" action="{{ route('admin.admins.update', $admin) }}" class="card grid max-w-2xl gap-4 p-5 sm:p-8">
@csrf @method("PATCH")
<label class="block"><span class="label">Name</span><input class="field" type="text" name="name" value="{{ old('name', $admin->name) }}" required>@error('name')<span class="err">{{ $message }}</span>@enderror</label>
<label class="block"><span class="label">Email</span><input class="field" type="email" name="email" value="{{ old('email', $admin->email) }}" required>@error('email')<span class="err">{{ $message }}</span>@enderror</label>
<label class="block"><span class="label">Role</span><select class="field" name="role_id" required><option value="">Select a role</option>@foreach ($roles as $role)<option value="{{ $role->id }}" @selected(old('role_id', $admin->role_id) == $role->id)>{{ $role->name }}</option>@endforeach</select>@error('role_id')<span class="err">{{ $message }}</span>@enderror</label>
<label class="block"><span class="label">New password (leave blank to keep)</span><input class="field" type="password" name="password" autocomplete="new-password">@error('password')<span class="err">{{ $message }}</span>@enderror</label>
<label class="block"><span class="label">Confirm password</span><input class="field" type="password" name="password_confirmation" autocomplete="new-password">@error('password_confirmation')<span class="err">{{ $message }}</span>@enderror</label>
<label class="flex items-center gap-2"><input type="checkbox" name="is_active" value="1" class="rounded border-line text-brand-600" @checked(old('_token') ? old('is_active') : $admin->is_active)> Active</label>
<div class="flex gap-2"><button class="btn btn-primary">Save</button><a class="btn btn-line" href="{{ route('admin.admins.list') }}">Cancel</a></div>
</form>
@endsection
