@extends('frontend.dashboard')

@section('frontend_contents')
<x-account-shell title="Edit Profile" :user="$user">
<section class="card mb-5 flex flex-col items-center gap-5 p-6 text-center sm:flex-row sm:text-left" aria-labelledby="photo-h"><x-account-avatar :user="$user" size="size-28 text-3xl" class="shrink-0" />
<div class="min-w-0 flex-1"><h2 id="photo-h" class="text-lg">Profile photo</h2><p class="mt-1 text-sm">JPG, PNG or WebP, up to 3 MB.</p>
<div class="mt-3 flex flex-wrap justify-center gap-2 sm:justify-start"><form method="POST" action="{{ route('frontend.account.avatar.store') }}" enctype="multipart/form-data">@csrf<label class="btn btn-primary btn-sm cursor-pointer">Upload photo<input type="file" name="avatar" accept="image/jpeg,image/png,image/webp" class="sr-only" data-autosubmit data-max="3145728"></label></form>
@if ($user->avatar)<form method="POST" action="{{ route('frontend.account.avatar.delete') }}" data-confirm="Remove your photo?" data-confirm-button="Remove">@csrf @method('DELETE')<button class="btn btn-line btn-sm">Remove photo</button></form>@endif</div>
@error('avatar') <span class="err">{{ $message }}</span> @enderror</div></section>
<form data-form="profile" data-server novalidate method="POST" action="{{ route('frontend.account.profile.update') }}" class="card grid gap-4 p-5 sm:grid-cols-2">@csrf @method('PATCH')
<label class="block "><span class="label">Full name</span><input class="field" type="text" name="name" value="{{ old('name', $user->name) }}" required>@error('name') <span class="err">{{ $message }}</span> @enderror</label>
<label class="block "><span class="label">Email</span><input class="field" type="email" name="email" value="{{ old('email', $user->email) }}" required>@error('email') <span class="err">{{ $message }}</span> @enderror</label>
<label class="block "><span class="label">Mobile number</span><input class="field" type="tel" name="phone" value="{{ old('phone', $user->phone) }}" required>@error('phone') <span class="err">{{ $message }}</span> @enderror</label>
<label class="block "><span class="label">Current password (only needed to change your email)</span><input class="field" type="password" name="current_password" autocomplete="current-password">@error('current_password') <span class="err">{{ $message }}</span> @enderror</label>
<div class="sm:col-span-2"><button class="btn btn-primary">Save profile</button></div></form>
</x-account-shell>
@endsection
