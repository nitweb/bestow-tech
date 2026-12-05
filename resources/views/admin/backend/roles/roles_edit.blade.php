@extends('admin.dashboard')

@section('admin_title', 'Edit role')

@section('admin_contents')
<div class="mb-5 flex flex-wrap items-center justify-between gap-3"><h1 class="text-2xl">Edit role</h1></div>
<form method="POST" action="{{ route('admin.roles.update', $role) }}" class="card grid max-w-3xl gap-4 p-5 sm:p-8">
@csrf @method("PATCH")
<label class="block"><span class="label">Role name</span><input class="field" type="text" name="name" value="{{ old('name', $role->name) }}" required>@error('name')<span class="err">{{ $message }}</span>@enderror</label>
<label class="block"><span class="label">Description</span><input class="field" type="text" name="description" value="{{ old('description', $role->description) }}" >@error('description')<span class="err">{{ $message }}</span>@enderror</label>
@php($chosen = old('_token') ? old('permissions', []) : $role->permissions->modelKeys())
<div class="grid gap-4 sm:grid-cols-2">
@foreach ($modules as $module => $permissions)
<fieldset class="rounded-xl border border-line p-4"><legend class="label px-1">{{ $module }}</legend>
@foreach ($permissions as $permission)
<label class="flex items-center gap-2 py-1"><input type="checkbox" name="permissions[]" value="{{ $permission->id }}" class="rounded border-line text-brand-600" @checked(in_array($permission->id, $chosen))> {{ $permission->name }}</label>
@endforeach
</fieldset>
@endforeach
</div>
<div class="flex gap-2"><button class="btn btn-primary">Save</button><a class="btn btn-line" href="{{ route('admin.roles.list') }}">Cancel</a></div>
</form>
@endsection
