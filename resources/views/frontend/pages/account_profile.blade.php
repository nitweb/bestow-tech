@extends('frontend.dashboard')

@section('frontend_contents')
<x-account-shell title="My Profile" :user="$user">
<section class="card mb-5 flex flex-col items-center gap-5 p-6 text-center sm:flex-row sm:text-left" aria-labelledby="photo-h"><x-account-avatar :user="$user" size="size-28 text-3xl" class="shrink-0" />
<div class="min-w-0 flex-1"><h2 id="photo-h" class="text-lg">Profile photo</h2><p class="mt-1 text-sm">JPG, PNG or WebP, up to 3 MB.</p>
<div class="mt-3 flex flex-wrap justify-center gap-2 sm:justify-start"><form method="POST" action="{{ route('frontend.account.avatar.store') }}" enctype="multipart/form-data">@csrf<label class="btn btn-primary btn-sm cursor-pointer">Upload photo<input type="file" name="avatar" accept="image/jpeg,image/png,image/webp" class="sr-only" data-autosubmit data-max="3145728"></label></form>
@if ($user->avatar)<form method="POST" action="{{ route('frontend.account.avatar.delete') }}" data-confirm="Remove your photo?" data-confirm-button="Remove">@csrf @method('DELETE')<button class="btn btn-line btn-sm">Remove photo</button></form>@endif</div>
@error('avatar') <span class="err">{{ $message }}</span> @enderror</div></section>
<div class="card p-5 sm:p-8"><table class="table-spec"><tbody><tr><th scope="row">Full name</th><td>{{ $user->name }}</td></tr><tr><th scope="row">Email</th><td>{{ $user->email }}</td></tr><tr><th scope="row">Mobile number</th><td>{{ $user->phone ?? 'Not added yet' }}</td></tr><tr><th scope="row">Default address</th><td>{{ $defaultAddress?->line() ?? 'None saved' }}</td></tr></tbody></table><a class="btn btn-primary mt-5" href="{{ route('frontend.account.profile.edit') }}">Edit profile</a></div>
</x-account-shell>
@endsection
