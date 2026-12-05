@extends('admin.layouts.auth')

@section('admin_title', 'Admin login')

@section('admin_contents')
<h1 class="mb-5 text-2xl">Admin login</h1>
<form method="POST" action="{{ route('admin.login') }}" class="grid gap-4">
@csrf
<label class="block"><span class="label">Email</span><input class="field" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">@error('email')<span class="err">{{ $message }}</span>@enderror</label>
<label class="block"><span class="label">Password</span><input class="field" type="password" name="password" required autocomplete="current-password">@error('password')<span class="err">{{ $message }}</span>@enderror</label>
<label class="flex items-center gap-2"><input type="checkbox" name="remember" class="rounded border-line text-brand-600"> Remember me</label>
<button class="btn btn-primary">Log in</button>
<a class="text-brand-700 underline" href="{{ route('admin.password.request') }}">Forgot your password?</a>
</form>
@endsection
