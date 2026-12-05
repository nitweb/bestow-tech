@extends('frontend.dashboard')

@section('frontend_contents')
<div class="wrap py-10 sm:py-16"><div class="card mx-auto max-w-lg p-6 sm:p-10"><h1 class="text-2xl">Set a new password</h1><p class="mt-1 text-sm">Use at least 8 characters with letters and numbers.</p>
<form data-form="reset" data-server novalidate class="mt-6 grid gap-4" method="POST" action="{{ route('password.store') }}">@csrf<input type="hidden" name="token" value="{{ $token }}">
<label class="block"><span class="label">Email</span><input class="field" type="email" name="email" value="{{ old('email', $email) }}" required autocomplete="email">@error('email') <span class="err">{{ $message }}</span> @enderror</label>
<label class="block"><span class="label">New password</span><input class="field" type="password" name="password" required autocomplete="new-password">@error('password') <span class="err">{{ $message }}</span> @enderror</label><label class="block"><span class="label">Confirm new password</span><input class="field" type="password" name="password_confirmation" required autocomplete="new-password">@error('password_confirmation') <span class="err">{{ $message }}</span> @enderror</label><button class="btn btn-primary">Save new password</button></form></div></div>
@endsection
