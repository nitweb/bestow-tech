@extends('admin.dashboard')

@section('admin_title', 'My account')

@section('admin_contents')
<div class="mb-5 flex flex-wrap items-center justify-between gap-3"><h1 class="text-2xl">My account</h1></div>
<div class="grid max-w-5xl items-start gap-4 lg:grid-cols-2">
<form method="POST" action="{{ route('admin.account.update') }}" class="card grid gap-4 p-5 sm:p-8">
@csrf @method('PATCH')
<h2 class="text-lg">Details</h2>
<label class="block"><span class="label">Name</span><input class="field" type="text" name="name" value="{{ old('name', $admin->name) }}" required>@error('name')<span class="err">{{ $message }}</span>@enderror</label>
<label class="block"><span class="label">Email</span><input class="field" type="email" name="email" value="{{ old('email', $admin->email) }}" required>@error('email')<span class="err">{{ $message }}</span>@enderror</label>
<label class="block"><span class="label">Current password</span><input class="field" type="password" name="current_password" required autocomplete="current-password">@error('current_password')<span class="err">{{ $message }}</span>@enderror</label>
<button class="btn btn-primary justify-self-start">Save details</button>
</form>
<form method="POST" action="{{ route('admin.account.password') }}" class="card grid gap-4 p-5 sm:p-8">
@csrf @method('PUT')
<h2 class="text-lg">Password</h2>
<label class="block"><span class="label">Current password</span><input class="field" type="password" name="current_password" required autocomplete="current-password">@error('current_password')<span class="err">{{ $message }}</span>@enderror</label>
<label class="block"><span class="label">New password (12+ characters)</span><input class="field" type="password" name="password" required autocomplete="new-password">@error('password')<span class="err">{{ $message }}</span>@enderror</label>
<label class="block"><span class="label">Confirm new password</span><input class="field" type="password" name="password_confirmation" required autocomplete="new-password">@error('password_confirmation')<span class="err">{{ $message }}</span>@enderror</label>
<button class="btn btn-primary justify-self-start">Change password</button>
</form>
</div>
@endsection
