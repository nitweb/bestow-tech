@extends('admin.layouts.auth')

@section('admin_title', 'Choose a new password')

@section('admin_contents')
<h1 class="mb-5 text-2xl">Choose a new password</h1>
<form method="POST" action="{{ route('admin.password.store') }}" class="grid gap-4">
@csrf
<input type="hidden" name="token" value="{{ $request->route('token') }}">
<label class="block"><span class="label">Email</span><input class="field" type="email" name="email" value="{{ old('email', $request->email) }}" required autocomplete="username">@error('email')<span class="err">{{ $message }}</span>@enderror</label>
<label class="block"><span class="label">New password</span><input class="field" type="password" name="password" required autocomplete="new-password">@error('password')<span class="err">{{ $message }}</span>@enderror</label>
<label class="block"><span class="label">Confirm password</span><input class="field" type="password" name="password_confirmation" required autocomplete="new-password">@error('password_confirmation')<span class="err">{{ $message }}</span>@enderror</label>
<button class="btn btn-primary">Reset password</button>
</form>
@endsection
