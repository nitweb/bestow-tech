@extends('frontend.dashboard')

@section('frontend_contents')
<x-account-shell title="Account Settings" :user="$user">
<form method="POST" action="{{ route('frontend.account.settings.update') }}" class="card grid gap-3 p-5">@csrf @method('PATCH')<h2 class="text-lg">Notifications</h2><label class="flex gap-2 text-sm"><input type="checkbox" name="email_offers" value="1" class="size-4 accent-[#f7941e]" @checked($user->email_offers)>Email me offers</label><label class="flex gap-2 text-sm"><input type="checkbox" name="sms_updates" value="1" class="size-4 accent-[#f7941e]" @checked($user->sms_updates)>SMS order updates</label><div><button class="btn btn-primary">Save settings</button></div></form>
<form data-form="password" data-server novalidate method="POST" action="{{ route('password.update') }}" class="card mt-5 grid gap-4 p-5 sm:grid-cols-2">@csrf @method('PUT')<h2 class="text-lg sm:col-span-2">Change password</h2>
<label class="block"><span class="label">Current password</span><input class="field" type="password" name="current_password" required autocomplete="current-password">@error('current_password', 'updatePassword') <span class="err">{{ $message }}</span> @enderror</label><span></span>
<label class="block"><span class="label">New password</span><input class="field" type="password" name="password" required autocomplete="new-password">@error('password', 'updatePassword') <span class="err">{{ $message }}</span> @enderror</label>
<label class="block"><span class="label">Confirm new password</span><input class="field" type="password" name="password_confirmation" required autocomplete="new-password"></label><div class="sm:col-span-2"><button class="btn btn-primary">Update password</button></div></form>
<form data-form="delete-account" data-server data-existing-password novalidate method="POST" action="{{ route('frontend.account.destroy') }}" data-confirm="Delete your account?" data-confirm-text="Your profile and saved addresses will be removed. This cannot be undone." data-confirm-button="Delete account" class="card mt-5 grid gap-3 p-5">@csrf @method('DELETE')<h2 class="text-lg">Delete account</h2>
<label class="block max-w-sm"><span class="label">Your password</span><input class="field" type="password" name="password" required autocomplete="current-password">@error('password', 'userDeletion') <span class="err">{{ $message }}</span> @enderror</label><div><button class="btn btn-line">Delete account</button></div></form>
</x-account-shell>
@endsection
