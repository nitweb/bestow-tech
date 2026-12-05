@extends('admin.layouts.auth')

@section('admin_title', 'Reset your password')

@section('admin_contents')
<h1 class="mb-5 text-2xl">Reset your password</h1>
<form method="POST" action="{{ route('admin.password.email') }}" class="grid gap-4">
@csrf
<label class="block"><span class="label">Email</span><input class="field" type="email" name="email" value="{{ old('email') }}" required autofocus>@error('email')<span class="err">{{ $message }}</span>@enderror</label>
<button class="btn btn-primary">Email me a reset link</button>
<a class="text-brand-700 underline" href="{{ route('admin.login') }}">Back to login</a>
</form>
@endsection
